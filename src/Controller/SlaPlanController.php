<?php

namespace App\Controller;

use App\Entity\SlaPlan;
use App\Form\SlaPlanType;
use App\Repository\SlaPlanRepository;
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
        return $this->render('sla_plan/index.html.twig', [
            'sla_plans' => $slaPlanRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_sla_plan_new', methods: ['GET', 'POST'])]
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
    public function show(SlaPlan $slaPlan): Response
    {
        return $this->render('sla_plan/show.html.twig', [
            'sla_plan' => $slaPlan,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_sla_plan_edit', methods: ['GET', 'POST'])]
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
    public function delete(Request $request, SlaPlan $slaPlan, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$slaPlan->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($slaPlan);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_sla_plan_index', [], Response::HTTP_SEE_OTHER);
    }
}
