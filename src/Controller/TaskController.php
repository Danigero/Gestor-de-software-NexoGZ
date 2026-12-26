<?php

namespace App\Controller;

use App\Entity\Task;
use App\Entity\User;
use App\Form\TaskType;
use App\Repository\TaskRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/task')]
final class TaskController extends AbstractController
{
    #[Route(name: 'app_task_index', methods: ['GET'])]
    public function index(Request $request, TaskRepository $taskRepository): Response
    {
        $status = $request->query->get('status');
        $user = $this->requireUser();

        if ($user->getPrimaryRole() === User::ROLE_USER) {
            $tasks = $taskRepository->findVisibleTo($user, $status);
        } elseif ($status) {
            $tasks = $taskRepository->findBy(['status' => $status]);
        } else {
            $tasks = $taskRepository->findAll();
        }

        return $this->render('task/index.html.twig', [
            'tasks' => $tasks,
            'current_status' => $status,
            'can_manage_tasks' => $user->getPrimaryRole() === User::ROLE_ADMIN,
            'is_programmer' => $user->getPrimaryRole() === User::ROLE_USER,
        ]);
    }

    #[Route('/new', name: 'app_task_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $task = new Task();
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($task);
            $entityManager->flush();

            return $this->redirectToRoute('app_task_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('task/new.html.twig', [
            'task' => $task,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_task_show', methods: ['GET'])]
    public function show(Task $task, ProjectAccess $projectAccess): Response
    {
        $user = $this->requireUser();
        $projectAccess->requireTaskView($user, $task);

        return $this->render('task/show.html.twig', [
            'task' => $task,
            'can_manage_tasks' => $user->getPrimaryRole() === User::ROLE_ADMIN,
            'can_update_status' => $projectAccess->canUpdateTask($user, $task),
        ]);
    }

    #[Route('/{id}/dashboard', name: 'app_task_dashboard', methods: ['GET'])]
    public function dashboard(Task $task, ProjectAccess $projectAccess): Response
    {
        $user = $this->requireUser();
        $projectAccess->requireTaskView($user, $task);

        $project = $task->getProject();
        $relatedTasks = [];
        $completedRelatedTasks = 0;

        if ($project !== null) {
            foreach ($project->getTasks() as $relatedTask) {
                $status = strtolower(trim((string) $relatedTask->getStatus()));
                if (in_array($status, ['completada', 'completado', 'done', 'completed', 'complete', 'finalizada', 'finalizado'], true)) {
                    $completedRelatedTasks++;
                }

                if ($relatedTask !== $task) {
                    $relatedTasks[] = $relatedTask;
                }
            }
        }

        return $this->render('task/dashboard.html.twig', [
            'task' => $task,
            'project' => $project,
            'related_tasks' => array_slice($relatedTasks, 0, 5),
            'project_task_count' => $project !== null ? $project->getTasks()->count() : 0,
            'completed_related_tasks' => $completedRelatedTasks,
            'can_manage_tasks' => $user->getPrimaryRole() === User::ROLE_ADMIN,
            'can_update_status' => $projectAccess->canUpdateTask($user, $task),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_task_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Task $task, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(TaskType::class, $task);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_task_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('task/edit.html.twig', [
            'task' => $task,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_task_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Task $task, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$task->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($task);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_task_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/status', name: 'app_task_status', methods: ['POST'])]
    public function updateStatus(
        Request $request,
        Task $task,
        ProjectAccess $projectAccess,
        EntityManagerInterface $entityManager,
    ): Response {
        $user = $this->requireUser();
        $projectAccess->requireTaskUpdate($user, $task);

        if (!$this->isCsrfTokenValid('task_status_' . $task->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('El token de seguridad no es válido.');
        }

        $newStatus = $request->getPayload()->getString('status');
        if (!\in_array($newStatus, ['Pendiente', 'En proceso', 'En desarrollo', 'En revisión', 'Completada'], true)) {
            throw $this->createNotFoundException('El estado solicitado no es válido.');
        }

        if ($task->getStatus() !== $newStatus) {
            $task->setStatus($newStatus);
            $entityManager->flush();
            $this->addFlash('success', 'El estado de la tarea se actualizó.');
        }

        return $this->redirectToRoute('app_task_dashboard', ['id' => $task->getId()]);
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