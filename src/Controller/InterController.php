<?php

namespace App\Controller;

use App\Entity\Inter;
use App\Form\InterType;
use App\Repository\InterRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/inter')]
final class InterController extends AbstractController
{
    #[Route(name: 'app_inter_index', methods: ['GET'])]
    public function index(InterRepository $interRepository): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/inter/index.html.twig', [
                'inters' => $interRepository->findAll(),
            ]);
        }
        
        return $this->render('dashboardAdmin/inter/index.html.twig', [
            'inters' => $interRepository->findAll(),
        ]);
    }

    #[Route('/public', name: 'app_inter_public', methods: ['GET'])]
    public function publicInterfaces(InterRepository $interRepository): Response
    {
        $interfaces = $interRepository->findAll();
        $totalInterfaces = count($interfaces);

        return $this->render('viewer/inters.html.twig', [
            'interfaces' => $interfaces,
            'totalInterfaces' => $totalInterfaces,
        ]);
    }

    #[Route('/{id}/about', name: 'app_inter_about', methods: ['GET'])]
    public function about(Inter $inter): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/inter/about.html.twig', [
                'inter' => $inter,
            ]);
        }
        
        return $this->render('dashboardAdmin/inter/about.html.twig', [
            'inter' => $inter,
        ]);
    }

    #[Route('/new', name: 'app_inter_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $inter = new Inter();
        $form = $this->createForm(InterType::class, $inter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($inter);
            $entityManager->flush();

            return $this->redirectToRoute('app_inter_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/inter/new.html.twig', [
                'inter' => $inter,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/inter/new.html.twig', [
            'inter' => $inter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_inter_show', methods: ['GET'])]
    public function show(Inter $inter): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/inter/show.html.twig', [
                'inter' => $inter,
            ]);
        }
        
        return $this->render('dashboardAdmin/inter/show.html.twig', [
            'inter' => $inter,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_inter_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Inter $inter, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(InterType::class, $inter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_inter_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/inter/edit.html.twig', [
                'inter' => $inter,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/inter/edit.html.twig', [
            'inter' => $inter,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_inter_delete', methods: ['POST'])]
    public function delete(Request $request, Inter $inter, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$inter->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($inter);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_inter_index', [], Response::HTTP_SEE_OTHER);
    }
}
