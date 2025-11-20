<?php

namespace App\Controller;

use App\Entity\Vlan;
use App\Form\VlanType;
use App\Repository\VlanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/vlan')]
final class VlanController extends AbstractController
{
    
    #[Route(name: 'app_vlan_index', methods: ['GET'])]
    public function index(VlanRepository $vlanRepository): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/vlan/index.html.twig', [
                'vlans' => $vlanRepository->findAll(),
            ]);
        }
        
        return $this->render('dashboardAdmin/vlan/index.html.twig', [
            'vlans' => $vlanRepository->findAll(),
        ]);
    }

    #[Route('/public', name: 'app_vlan_public', methods: ['GET'])]
    public function publicVlans(VlanRepository $vlanRepository): Response
    {
        $vlans = $vlanRepository->findAll();
        $totalVlans = count($vlans);

        return $this->render('viewer/vlans.html.twig', [
            'vlans' => $vlans,
            'totalVlans' => $totalVlans,
        ]);
    }

    #[Route('/new', name: 'app_vlan_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $vlan = new Vlan();
        $form = $this->createForm(VlanType::class, $vlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($vlan);
            $entityManager->flush();

            return $this->redirectToRoute('app_vlan_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/vlan/new.html.twig', [
                'vlan' => $vlan,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/vlan/new.html.twig', [
            'vlan' => $vlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_vlan_show', methods: ['GET'])]
    public function show(Vlan $vlan): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/vlan/show.html.twig', [
                'vlan' => $vlan,
            ]);
        }
        
        return $this->render('dashboardAdmin/vlan/show.html.twig', [
            'vlan' => $vlan,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_vlan_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Vlan $vlan, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(VlanType::class, $vlan);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_vlan_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/vlan/edit.html.twig', [
                'vlan' => $vlan,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/vlan/edit.html.twig', [
            'vlan' => $vlan,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_vlan_delete', methods: ['POST'])]
    public function delete(Request $request, Vlan $vlan, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$vlan->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($vlan);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_vlan_index', [], Response::HTTP_SEE_OTHER);
    }
}
