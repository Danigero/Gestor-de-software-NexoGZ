<?php

namespace App\Controller;

use App\Entity\Project;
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
    public function index(ProjectRepository $projectRepository): Response
    {
        $projects = $projectRepository->findAll();

        return $this->render('team/index.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/team/project/{id}/add-member', name: 'app_project_add_member', methods: ['GET', 'POST'])]
    public function addMember(Project $project, Request $request, UserRepository $userRepository, EntityManagerInterface $em): Response
    {
        $allUsers = $userRepository->findAll();

        if ($request->isMethod('POST')) {
            $userId = $request->request->get('user_id');
            $user = $userRepository->find($userId);

            if ($user && !$project->getUsers()->contains($user)) {
                $project->addUser($user); // Método generado automáticamente por Doctrine en la entidad Project
                $em->persist($project);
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