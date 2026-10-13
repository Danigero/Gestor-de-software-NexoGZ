<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\User;
use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TeamController extends AbstractController
{
    #[Route('/team', name: 'app_team')]
    public function index(Request $request, ProjectRepository $projectRepository, UserRepository $userRepository): Response
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }
        $canManageTeam = $user->getPrimaryRole() === User::ROLE_ADMIN;
        $view = $request->query->getString('view') === 'users' ? 'users' : 'projects';

        return $this->render('team/index.html.twig', [
            'view' => $view,
            'projects' => $user->getPrimaryRole() === User::ROLE_USER
                ? $projectRepository->findVisibleTo($user)
                : $projectRepository->findAllWithUsers(),
            'users' => $canManageTeam || $user->getPrimaryRole() === User::ROLE_AUDITOR
                ? $userRepository->findAllWithTeams()
                : [$user],
            'can_manage_team' => $canManageTeam,
        ]);
    }

    #[Route('/team/project/{id}/add-member', name: 'app_project_add_member', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function addMember(Project $project, Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $allUsers = $userRepository->findAll();

        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid(
                'add_project_member_' . $project->getId(),
                $request->request->getString('_token'),
            )) {
                throw $this->createAccessDeniedException('El token de seguridad no es válido.');
            }

            $userId = $request->request->getInt('user_id');
            $user = $userRepository->find($userId);

            if ($user && !$project->getUsers()->contains($user)) {
                $user->addTeam($project);
                $em->flush();

                $this->addFlash('success', 'Miembro añadido exitosamente al equipo.');
                return $this->redirectToRoute('app_team');
            }
        }

        return $this->render('team/add_member.html.twig', [
            'project' => $project,
            'users' => $allUsers,
        ]);
    }
}