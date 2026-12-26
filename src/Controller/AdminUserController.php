<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AdminUserCreateType;
use App\Form\AdminUserAccessType;
use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/users')]
final class AdminUserController extends AbstractController
{
    #[Route('', name: 'app_admin_users', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('admin/users/index.html.twig', [
            'users' => $userRepository->findAllWithTeams(),
        ]);
    }

    #[Route('/new', name: 'app_admin_user_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $user = new User();
        $form = $this->createForm(AdminUserCreateType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($userRepository->findOneBy(['email' => $user->getEmail()]) !== null) {
                $form->get('email')->addError(new FormError('Ya existe una cuenta con este correo electrónico.'));
            } else {
                $role = (string) $form->get('role')->getData();
                $user->setRoles([$role]);
                $user->setPassword($passwordHasher->hashPassword(
                    $user,
                    (string) $form->get('plainPassword')->getData(),
                ));
                $user->setCreatedAt(new \DateTime());

                foreach ($form->get('projects')->getData() as $project) {
                    $user->addTeam($project);
                }

                $entityManager->persist($user);
                $entityManager->flush();

                $this->addFlash('success', 'El usuario se creó correctamente.');

                return $this->redirectToRoute('app_admin_users');
            }
        }

        return $this->render('admin/users/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/access', name: 'app_admin_user_access', methods: ['GET', 'POST'])]
    public function access(
        User $managedUser,
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        $form = $this->createForm(AdminUserAccessType::class, $managedUser);
        $form->get('role')->setData($managedUser->getPrimaryRole());
        $form->get('projects')->setData($managedUser->getTeams()->toArray());
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $role = (string) $form->get('role')->getData();
            $allowedRoles = [User::ROLE_ADMIN, User::ROLE_USER, User::ROLE_AUDITOR];
            if (!\in_array($role, $allowedRoles, true)) {
                $form->get('role')->addError(new FormError('Selecciona un rol válido.'));
            }

            $demotingLastAdmin = $managedUser->getPrimaryRole() === User::ROLE_ADMIN
                && $role !== User::ROLE_ADMIN
                && array_filter(
                    $userRepository->findAll(),
                    static fn (User $user): bool => $user->getPrimaryRole() === User::ROLE_ADMIN && $user !== $managedUser,
                ) === [];

            if ($demotingLastAdmin) {
                $form->get('role')->addError(new FormError('No puedes quitar el último rol de administrador.'));
            }

            if ($form->getErrors(true)->count() === 0) {
                $managedUser->setRoles([$role]);
                foreach ($managedUser->getTeams()->toArray() as $project) {
                    $managedUser->removeTeam($project);
                }
                foreach ($form->get('projects')->getData() as $project) {
                    $managedUser->addTeam($project);
                }

                $entityManager->flush();
                $this->addFlash('success', 'El rol y los proyectos autorizados se actualizaron.');

                return $this->redirectToRoute('app_admin_users');
            }
        }

        return $this->render('admin/users/access.html.twig', [
            'managed_user' => $managedUser,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/unlock', name: 'app_admin_user_unlock', methods: ['POST'])]
    public function unlock(User $managedUser, Request $request, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid(
            'unlock-user-'.$managedUser->getId(),
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Token de seguridad inválido.');
        }

        $managedUser->unlockLogin();
        $entityManager->flush();
        $this->addFlash('success', 'La cuenta se desbloqueó correctamente.');

        return $this->redirectToRoute('app_admin_user_access', ['id' => $managedUser->getId()]);
    }

    #[Route('/{id}/status', name: 'app_admin_user_status', methods: ['POST'])]
    public function updateStatus(
        User $managedUser,
        Request $request,
        EntityManagerInterface $entityManager,
    ): Response {
        if (!$this->isCsrfTokenValid(
            'user-status-'.$managedUser->getId(),
            $request->request->getString('_token'),
        )) {
            throw $this->createAccessDeniedException('Token de seguridad inválido.');
        }

        if ($managedUser === $this->getUser()) {
            $this->addFlash('error', 'No puedes desactivar tu propia cuenta.');

            return $this->redirectToRoute('app_admin_user_access', ['id' => $managedUser->getId()]);
        }

        if ($managedUser->isActive()) {
            $managedUser->deactivate();
            $message = 'La cuenta se desactivó. Se conservaron sus tareas e historial.';
        } else {
            $managedUser->activate();
            $message = 'La cuenta se reactivó.';
        }

        $entityManager->flush();
        $this->addFlash('success', $message);

        return $this->redirectToRoute('app_admin_user_access', ['id' => $managedUser->getId()]);
    }
}
