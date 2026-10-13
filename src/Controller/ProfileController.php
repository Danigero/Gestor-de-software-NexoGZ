<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ProfileType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ProfileController extends AbstractController
{
    #[Route('/settings/profile', name: 'app_profile_settings', methods: ['GET', 'POST'])]
    public function settings(
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        if ($user->getPrimaryRole() === User::ROLE_AUDITOR) {
            throw $this->createAccessDeniedException('La cuenta de auditor es de solo lectura.');
        }

        $originalEmail = $user->getEmail() ?? '';
        $originalFullName = $user->getFullName() ?? '';
        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);
        $profileImage = null;
        $previousImage = null;
        $uploadDirectory = '';

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = (string) $form->get('newPassword')->getData();
            $currentPassword = (string) $form->get('currentPassword')->getData();
            $emailChanged = $originalEmail !== $user->getEmail();

            if ($emailChanged && $userRepository->findOneBy(['email' => $user->getEmail()]) !== null) {
                $form->get('email')->addError(new FormError('Ese correo ya está registrado.'));
            }

            if (($emailChanged || $newPassword !== '') && !$passwordHasher->isPasswordValid($user, $currentPassword)) {
                $form->get('currentPassword')->addError(new FormError('La contraseña actual no es correcta.'));
            }

            $passwordLength = preg_match_all('/./us', $newPassword);
            if ($newPassword !== '' && ($passwordLength === false || $passwordLength < 8)) {
                $form->get('newPassword')->addError(new FormError('La nueva contraseña debe tener al menos 8 caracteres.'));
            }

            if ($form->getErrors(true)->count() === 0) {
                if ($newPassword !== '') {
                    $user->setPassword($passwordHasher->hashPassword($user, $newPassword));
                }

                /** @var UploadedFile|null $profileImage */
                $profileImage = $form->get('profileImage')->getData();
                if ($profileImage instanceof UploadedFile) {
                    $uploadDirectory = implode(DIRECTORY_SEPARATOR, [
                        $this->getParameter('kernel.project_dir'),
                        'public',
                        'uploads',
                        'profile',
                    ]);
                    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
                        throw new \RuntimeException('No se pudo crear el directorio para las imágenes de perfil.');
                    }

                    $previousImage = $user->getProfileImageFilename();
                    $filename = bin2hex(random_bytes(16)) . '.jpg';
                    $profileImage->move($uploadDirectory, $filename);
                    $user->setProfileImageFilename($filename);
                }

                $entityManager->flush();

                if (
                    $profileImage instanceof UploadedFile
                    && $previousImage !== null
                    && preg_match('/\A[a-f0-9]{32}\.jpg\z/', $previousImage)
                ) {
                    $previousImagePath = $uploadDirectory . DIRECTORY_SEPARATOR . $previousImage;
                    if (is_file($previousImagePath) && !unlink($previousImagePath)) {
                        throw new \RuntimeException('No se pudo reemplazar la foto de perfil anterior.');
                    }
                }

                $this->addFlash('success', 'Tus datos se actualizaron correctamente.');

                return $this->redirectToRoute('app_profile_settings');
            }
        }

        if ($form->isSubmitted() && !$form->isValid()) {
            $user->setEmail($originalEmail);
            $user->setFullName($originalFullName);
        }

        return $this->render('profile/settings.html.twig', [
            'form' => $form,
            'user' => $user,
        ]);
    }
}
