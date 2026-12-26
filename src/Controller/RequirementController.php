<?php

namespace App\Controller;

use App\Entity\Requirement;
use App\Entity\User;
use App\Form\RequirementType;
use App\Repository\RequirementRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/requirement')]
final class RequirementController extends AbstractController
{
    #[Route(name: 'app_requirement_index', methods: ['GET'])]
    public function index(RequirementRepository $requirementRepository): Response
    {
        $user = $this->requireUser();
        $requirements = $user->getPrimaryRole() === User::ROLE_USER
            ? $requirementRepository->findVisibleTo($user)
            : $requirementRepository->findAll();

        return $this->render('requirement/index.html.twig', [
            'requirements' => $requirements,
            'scope_summary' => $requirementRepository->getScopeSummary($user),
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/new', name: 'app_requirement_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $requirement = new Requirement();
        $form = $this->createForm(RequirementType::class, $requirement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($requirement);
            $entityManager->flush();

            return $this->redirectToRoute('app_requirement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('requirement/new.html.twig', [
            'requirement' => $requirement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/dashboard', name: 'app_requirement_dashboard', methods: ['GET'])]
    public function dashboard(Requirement $requirement, ProjectAccess $projectAccess): Response
    {
        $project = $requirement->getProject();
        if ($project === null) {
            throw $this->createNotFoundException();
        }

        $projectAccess->requireProjectView($this->requireUser(), $project);

        $tasks = $requirement->getTasks();
        $completedTasks = 0;
        foreach ($tasks as $task) {
            if (in_array(strtolower(trim((string) $task->getStatus())), [
                'completada',
                'completado',
                'done',
                'completed',
                'complete',
                'finalizada',
                'finalizado',
            ], true)) {
                $completedTasks++;
            }
        }

        return $this->render('requirement/dashboard.html.twig', [
            'requirement' => $requirement,
            'project' => $project,
            'tasks' => $tasks,
            'completed_tasks' => $completedTasks,
            'can_manage_records' => $this->requireUser()->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/{id}', name: 'app_requirement_show', methods: ['GET'])]
    public function show(Requirement $requirement, ProjectAccess $projectAccess): Response
    {
        $project = $requirement->getProject();
        if ($project === null) {
            throw $this->createNotFoundException();
        }
        $projectAccess->requireProjectView($this->requireUser(), $project);

        return $this->render('requirement/show.html.twig', [
            'requirement' => $requirement,
            'can_manage_records' => $this->requireUser()->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_requirement_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Requirement $requirement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(RequirementType::class, $requirement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_requirement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('requirement/edit.html.twig', [
            'requirement' => $requirement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_requirement_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Requirement $requirement, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$requirement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($requirement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_requirement_index', [], Response::HTTP_SEE_OTHER);
    }

    private function requireUser(): User
    {
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        return $user;
    }
}
