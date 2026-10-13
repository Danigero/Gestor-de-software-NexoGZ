<?php

namespace App\Controller;

use App\Entity\Expense;
use App\Entity\User;
use App\Form\ExpenseType;
use App\Repository\ExpenseRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/expense')]
final class ExpenseController extends AbstractController
{
    #[Route(name: 'app_expense_index', methods: ['GET'])]
    public function index(ExpenseRepository $expenseRepository): Response
    {
        $user = $this->requireUser();
        $expenses = $user->getPrimaryRole() === User::ROLE_USER
            ? $expenseRepository->findVisibleTo($user)
            : $expenseRepository->findBy([], ['date' => 'DESC']);
        $monthStart = new \DateTimeImmutable('first day of this month midnight');
        $nextMonth = $monthStart->modify('+1 month');
        $monthlyExpenseTotals = [];
        $linkedProjectIds = [];

        foreach ($expenses as $expense) {
            if ($expense->getProject() !== null) {
                $linkedProjectIds[$expense->getProject()->getId()] = true;
            }

            if ($expense->getDate() === null || $expense->getDate() < $monthStart || $expense->getDate() >= $nextMonth) {
                continue;
            }

            $project = $expense->getProject();
            $currency = trim((string) ($project?->getCurrency() ?? ''));
            if ($currency === '') {
                $currency = $project !== null
                    ? 'Sin moneda · '.$project->getName().' (#'.$project->getId().')'
                    : 'Sin moneda · gasto #'.$expense->getId();
            }
            $monthlyExpenseTotals[$currency] = ($monthlyExpenseTotals[$currency] ?? 0) + (float) $expense->getAmount();
        }
        $monthNames = [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        $today = new \DateTimeImmutable();

        return $this->render('expense/index.html.twig', [
            'expenses' => $expenses,
            'monthly_expense_totals' => $monthlyExpenseTotals,
            'linked_project_count' => count($linkedProjectIds),
            'month_label' => ucfirst($monthNames[(int) $today->format('n')]).' '.$today->format('Y'),
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/new', name: 'app_expense_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $expense = new Expense();
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($expense);
            $entityManager->flush();

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/new.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/dashboard', name: 'app_expense_dashboard', methods: ['GET'])]
    public function dashboard(Expense $expense, ProjectAccess $projectAccess): Response
    {
        $project = $expense->getProject();
        $user = $this->requireUser();
        if ($project !== null) {
            $projectAccess->requireProjectView($user, $project);
        } elseif ($user->getPrimaryRole() === User::ROLE_USER) {
            throw $this->createAccessDeniedException();
        }

        $projectExpenses = $project?->getExpenses()->toArray() ?? [$expense];
        usort($projectExpenses, static function (Expense $first, Expense $second): int {
            return ($second->getDate()?->getTimestamp() ?? 0) <=> ($first->getDate()?->getTimestamp() ?? 0);
        });

        $monthStart = new \DateTimeImmutable('first day of this month midnight');
        $nextMonth = $monthStart->modify('+1 month');
        $monthlyProjectExpenseTotal = 0.0;
        $expensesByCategory = [];

        foreach ($projectExpenses as $projectExpense) {
            $category = trim($projectExpense->getCategory()) ?: 'Sin categoría';
            $expensesByCategory[$category] = ($expensesByCategory[$category] ?? 0) + (float) $projectExpense->getAmount();

            if ($projectExpense->getDate() !== null && $projectExpense->getDate() >= $monthStart && $projectExpense->getDate() < $nextMonth) {
                $monthlyProjectExpenseTotal += (float) $projectExpense->getAmount();
            }
        }

        arsort($expensesByCategory);
        $budget = $project?->getTotalBudget() !== null ? (float) $project->getTotalBudget() : null;
        $totalProjectExpenses = array_sum(array_map(
            static fn (Expense $projectExpense): float => (float) $projectExpense->getAmount(),
            $projectExpenses,
        ));

        return $this->render('expense/dashboard.html.twig', [
            'expense' => $expense,
            'project' => $project,
            'project_expenses' => $projectExpenses,
            'monthly_project_expense_total' => $monthlyProjectExpenseTotal,
            'total_project_expenses' => $totalProjectExpenses,
            'expenses_by_category' => $expensesByCategory,
            'max_category_expense' => $expensesByCategory === [] ? 0 : max($expensesByCategory),
            'budget' => $budget,
            'budget_remaining' => $budget !== null ? $budget - $totalProjectExpenses : null,
            'project_tasks' => array_slice($project?->getTasks()->toArray() ?? [], 0, 5),
            'project_requirements' => array_slice($project?->getRequirements()->toArray() ?? [], 0, 5),
            'project_sprints' => array_slice($project?->getSprints()->toArray() ?? [], 0, 5),
            'project_users' => $project?->getUsers()->toArray() ?? [],
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/{id}', name: 'app_expense_show', methods: ['GET'])]
    public function show(Expense $expense): Response
    {
        return $this->redirectToRoute('app_expense_dashboard', ['id' => $expense->getId()]);
    }

    #[Route('/{id}/edit', name: 'app_expense_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ExpenseType::class, $expense);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('expense/edit.html.twig', [
            'expense' => $expense,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_expense_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Expense $expense, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$expense->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($expense);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_expense_index', [], Response::HTTP_SEE_OTHER);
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
