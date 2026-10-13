<?php

namespace App\Controller;

use App\Entity\Sprint;
use App\Entity\User;
use App\Form\SprintType;
use App\Repository\SprintRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sprint')]
final class SprintController extends AbstractController
{
    #[Route(name: 'app_sprint_index', methods: ['GET'])]
    public function index(SprintRepository $sprintRepository): Response
    {
        $user = $this->requireUser();
        $sprints = $user->getPrimaryRole() === User::ROLE_USER
            ? $sprintRepository->findVisibleTo($user)
            : $sprintRepository->findAll();

        return $this->render('sprint/index.html.twig', [
            'sprints' => $sprints,
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/new', name: 'app_sprint_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sprint = new Sprint();
        $form = $this->createForm(SprintType::class, $sprint);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sprint);
            $entityManager->flush();

            return $this->redirectToRoute('app_sprint_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sprint/new.html.twig', [
            'sprint' => $sprint,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/dashboard', name: 'app_sprint_dashboard', methods: ['GET'])]
    public function dashboard(Sprint $sprint, ProjectAccess $projectAccess): Response
    {
        $project = $sprint->getProject();
        if ($project === null) {
            throw $this->createNotFoundException();
        }

        $user = $this->requireUser();
        $projectAccess->requireProjectView($user, $project);

        $tasks = $sprint->getTasks();
        $completedTasks = 0;
        $taskStatusCounts = [
            'Completadas' => 0,
            'En progreso' => 0,
            'Pendientes' => 0,
            'Otros estados' => 0,
        ];

        foreach ($tasks as $task) {
            $status = strtolower(trim((string) $task->getStatus()));
            if (in_array($status, ['completada', 'completado', 'done', 'completed', 'complete', 'finalizada', 'finalizado'], true)) {
                $completedTasks++;
                $taskStatusCounts['Completadas']++;
            } elseif (str_contains($status, 'progreso') || str_contains($status, 'proceso') || str_contains($status, 'progress') || str_contains($status, 'desarrollo')) {
                $taskStatusCounts['En progreso']++;
            } elseif (str_contains($status, 'pendiente') || str_contains($status, 'pending') || str_contains($status, 'por hacer')) {
                $taskStatusCounts['Pendientes']++;
            } else {
                $taskStatusCounts['Otros estados']++;
            }
        }

        return $this->render('sprint/dashboard.html.twig', [
            'sprint' => $sprint,
            'project' => $project,
            'tasks' => $tasks,
            'completed_tasks' => $completedTasks,
            'progress' => $tasks->count() > 0 ? (int) round(($completedTasks / $tasks->count()) * 100) : 0,
            'task_status_counts' => $taskStatusCounts,
            'max_task_status_count' => max($taskStatusCounts),
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/{id}', name: 'app_sprint_show', methods: ['GET'])]
    public function show(Sprint $sprint, ProjectAccess $projectAccess): Response
    {
        $project = $sprint->getProject();
        if ($project === null) {
            throw $this->createNotFoundException();
        }
        $projectAccess->requireProjectView($this->requireUser(), $project);

        return $this->redirectToRoute('app_sprint_dashboard', ['id' => $sprint->getId()]);
    }

    #[Route('/{id}/edit', name: 'app_sprint_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Sprint $sprint, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SprintType::class, $sprint);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_sprint_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sprint/edit.html.twig', [
            'sprint' => $sprint,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sprint_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Sprint $sprint, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$sprint->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($sprint);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_sprint_index', [], Response::HTTP_SEE_OTHER);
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
