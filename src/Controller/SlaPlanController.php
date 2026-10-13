<?php

namespace App\Controller;

use App\Entity\SlaPlan;
use App\Entity\User;
use App\Form\SlaPlanType;
use App\Repository\SlaPlanRepository;
use App\Security\ProjectAccess;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sla/plan')]
final class SlaPlanController extends AbstractController
{
    #[Route(name: 'app_sla_plan_index', methods: ['GET'])]
    public function index(SlaPlanRepository $slaPlanRepository): Response
    {
        $user = $this->requireUser();
        $slaPlans = $user->getPrimaryRole() === User::ROLE_USER
            ? $slaPlanRepository->findVisibleTo($user)
            : $slaPlanRepository->findAll();

        return $this->render('sla_plan/index.html.twig', [
            'sla_plans' => $slaPlans,
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/new', name: 'app_sla_plan_new', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $slaPlan = new SlaPlan();
        $form = $this->createForm(SlaPlanType::class, $slaPlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($slaPlan);
            $entityManager->flush();

            return $this->redirectToRoute('app_sla_plan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sla_plan/new.html.twig', [
            'sla_plan' => $slaPlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sla_plan_show', methods: ['GET'])]
    public function show(SlaPlan $slaPlan, ProjectAccess $projectAccess): Response
    {
        $user = $this->requireUser();
        $project = $slaPlan->getProject();
        if ($project !== null) {
            $projectAccess->requireProjectView($user, $project);
        } elseif ($user->getPrimaryRole() === User::ROLE_USER) {
            throw $this->createNotFoundException();
        }

        return $this->render('sla_plan/show.html.twig', [
            'sla_plan' => $slaPlan,
            'can_manage_records' => $user->getPrimaryRole() === User::ROLE_ADMIN,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_sla_plan_edit', methods: ['GET', 'POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, SlaPlan $slaPlan, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SlaPlanType::class, $slaPlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_sla_plan_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sla_plan/edit.html.twig', [
            'sla_plan' => $slaPlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sla_plan_delete', methods: ['POST'])]
    #[\Symfony\Component\Security\Http\Attribute\IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, SlaPlan $slaPlan, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$slaPlan->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($slaPlan);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_sla_plan_index', [], Response::HTTP_SEE_OTHER);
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
