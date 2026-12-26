<?php

namespace App\Controller;

use App\Entity\Project;
use App\Entity\Sprint;
use App\Entity\User;
use App\Form\ProjectType;
use App\Repository\ProjectRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/project')]
final class ProjectController extends AbstractController
{
    #[Route(name: 'app_project_index', methods: ['GET'])]
    public function index(Request $request, ProjectRepository $projectRepository): Response
    {
        $search = trim($request->query->getString('search'));
        $user = $this->getUser();
        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $allProjects = $user->getPrimaryRole() !== User::ROLE_USER;
        $projects = $allProjects
            ? ($search === '' ? $projectRepository->findAll() : $projectRepository->findBySearch($search))
            : ($search === '' ? $projectRepository->findVisibleTo($user) : $projectRepository->findVisibleBySearch($search, $user));
        $activeProjectCount = 0;
        $projectTaskCount = 0;
        $projectExpenseCount = 0;

        foreach ($projects as $project) {
            if (in_array(strtolower(trim((string) $project->getStatus())), ['en progreso', 'en desarrollo', 'activo', 'active', 'in progress'], true)) {
                $activeProjectCount++;
            }

            $projectTaskCount += $project->getTasks()->count();
            $projectExpenseCount += $project->getExpenses()->count();
        }

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
            'search' => $search,
            'active_project_count' => $activeProjectCount,
            'project_task_count' => $projectTaskCount,
            'project_expense_count' => $projectExpenseCount,
        ]);
    }

    #[Route('/new', name: 'app_project_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $project = new Project();
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($project);
            $entityManager->flush();

            return $this->redirectToRoute('app_project_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('project/new.html.twig', [
            'project' => $project,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_project_show', methods: ['GET'])]
    public function show(Project $project, ProjectAccess $projectAccess): Response
    {
        $projectAccess->requireProjectView($this->requireUser(), $project);

        return $this->redirectToRoute('app_project_summary', ['id' => $project->getId()]);
    }

    #[Route('/{id}/edit', name: 'app_project_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Project $project, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProjectType::class, $project);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_project_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('project/edit.html.twig', [
            'project' => $project,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/summary', name: 'app_project_summary', methods: ['GET'])]
    public function summary(Project $project, ProjectAccess $projectAccess): Response
    {
        $projectAccess->requireProjectView($this->requireUser(), $project);

        $tasks = $project->getTasks();
        $totalTasks = count($tasks);

        $completedTasks = 0;
        $taskStatusCounts = [
            'Completadas' => 0,
            'En progreso' => 0,
            'Pendientes' => 0,
            'Otros estados' => 0,
        ];
        $teamWorkload = [];

        foreach ($project->getUsers() as $teamMember) {
            $teamWorkload[$teamMember->getId()] = [
                'user' => $teamMember,
                'taskCount' => 0,
            ];
        }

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

            $assignedUser = $task->getAssignedUser();
            if ($assignedUser !== null && array_key_exists($assignedUser->getId(), $teamWorkload)) {
                $teamWorkload[$assignedUser->getId()]['taskCount']++;
            }
        }

        $progressPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;

        $sprints = $project->getSprints()->toArray();
        usort($sprints, static function (Sprint $first, Sprint $second): int {
            $dateComparison = ($first->getStartDate()?->getTimestamp() ?? 0) <=> ($second->getStartDate()?->getTimestamp() ?? 0);

            return $dateComparison !== 0 ? $dateComparison : ($first->getId() <=> $second->getId());
        });

        $completedSprintStatuses = ['completada', 'completado', 'done', 'completed', 'complete', 'finalizada', 'finalizado'];
        $nextSprint = null;
        foreach ($sprints as $sprint) {
            if (!in_array(strtolower(trim((string) $sprint->getStatus())), $completedSprintStatuses, true)) {
                $nextSprint = $sprint;
                break;
            }
        }

        if ($nextSprint === null && $sprints !== []) {
            $nextSprint = $sprints[array_key_last($sprints)];
        }

        $expenses = $project->getExpenses()->toArray();
        $totalExpenses = count($expenses);
        $expenseTotal = 0.0;
        $expensesByCategory = [];

        foreach ($expenses as $expense) {
            $amount = (float) $expense->getAmount();
            $expenseTotal += $amount;
            $category = trim($expense->getCategory()) ?: 'Sin categoría';
            $expensesByCategory[$category] = ($expensesByCategory[$category] ?? 0) + $amount;
        }

        arsort($expensesByCategory);
        usort($expenses, static function ($first, $second): int {
            return ($second->getDate()?->getTimestamp() ?? 0) <=> ($first->getDate()?->getTimestamp() ?? 0);
        });

        $budget = $project->getTotalBudget() !== null ? (float) $project->getTotalBudget() : null;
        $budgetUsage = $budget !== null && $budget > 0 ? ($expenseTotal / $budget) * 100 : null;
        $maxCategoryExpense = $expensesByCategory === [] ? 0 : max($expensesByCategory);
        $maxTaskStatusCount = max($taskStatusCounts);

        return $this->render('project/summary.html.twig', [
            'project' => $project,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'progressPercentage' => $progressPercentage,
            'nextSprint' => $nextSprint,
            'taskStatusCounts' => $taskStatusCounts,
            'maxTaskStatusCount' => $maxTaskStatusCount,
            'expenseTotal' => $expenseTotal,
            'expensesByCategory' => $expensesByCategory,
            'maxCategoryExpense' => $maxCategoryExpense,
            'totalExpenses' => $totalExpenses,
            'recentExpenses' => array_slice($expenses, 0, 5),
            'budget' => $budget,
            'budgetUsage' => $budgetUsage,
            'teamWorkload' => array_values($teamWorkload),
        ]);
    }

    #[Route('/{id}', name: 'app_project_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Project $project, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$project->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($project);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_project_index', [], Response::HTTP_SEE_OTHER);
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
