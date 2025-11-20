<?php

namespace App\Controller;

use App\Entity\Devices;
use App\Form\DevicesType;
use App\Repository\DevicesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

#[Route('/devices')]
final class DevicesController extends AbstractController
{
    #[Route(name: 'app_devices_index', methods: ['GET'])]
    public function index(DevicesRepository $devicesRepository): Response
    {
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/devices/index.html.twig', [
                'devices' => $devicesRepository->findAll(),
            ]);
        }
        
        return $this->render('dashboardAdmin/devices/index.html.twig', [
            'devices' => $devicesRepository->findAll(),
        ]);
        
    }

    #[Route('/new', name: 'app_devices_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $device = new Devices();
        $form = $this->createForm(DevicesType::class, $device);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                // Simple filename sanitization without transliterator
                $safeFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($originalFilename));
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('devices_directory'),
                        $newFilename
                    );
                    $device->setImage($newFilename);
                } catch (FileException $e) {
                    // Handle exception if something happens during file upload
                }
            }

            $entityManager->persist($device);
            $entityManager->flush();

            return $this->redirectToRoute('app_devices_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/devices/new.html.twig', [
                'device' => $device,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/devices/new.html.twig', [
            'device' => $device,
            'form' => $form,
        ]);
    }

    #[Route('/public', name: 'app_devices_public', methods: ['GET'])]
    public function publicDevices(DevicesRepository $devicesRepository): Response
    {
        $devices = $devicesRepository->findAll();
        
        // Calculate statistics
        $totalDevices = count($devices);
        $activeDevices = 0;
        $manufacturers = [];
        $locations = [];
        
        foreach ($devices as $device) {
            // Count active devices
            if (strtolower($device->getStatus()) === 'active' || strtolower($device->getStatus()) === 'online') {
                $activeDevices++;
            }
            
            // Collect unique manufacturers and locations
            $manufacturers[$device->getManufacturer()] = true;
            $locations[$device->getLocation()] = true;
        }
        
        return $this->render('viewer/devices.html.twig', [
            'devices' => $devices,
            'totalDevices' => $totalDevices,
            'activeDevices' => $activeDevices,
            'uniqueManufacturers' => count($manufacturers),
            'uniqueLocations' => count($locations),
        ]);
    }

    #[Route('/{id}', name: 'app_devices_show', methods: ['GET'])]
    public function show(string $id, DevicesRepository $devicesRepository): Response
    {
        $device = $devicesRepository->find($id);
        
        if (!$device) {
            throw $this->createNotFoundException(sprintf('Device with ID %s not found', $id));
        }
        
        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/devices/show.html.twig', [
                'device' => $device,
            ]);
        }
        
        return $this->render('dashboardAdmin/devices/show.html.twig', [
            'device' => $device,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_devices_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, string $id, DevicesRepository $devicesRepository, EntityManagerInterface $entityManager): Response
    {
        $device = $devicesRepository->find($id);
        
        if (!$device) {
            throw $this->createNotFoundException(sprintf('Device with ID %s not found', $id));
        }
        
        $form = $this->createForm(DevicesType::class, $device);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                // Simple filename sanitization without transliterator
                $safeFilename = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($originalFilename));
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('devices_directory'),
                        $newFilename
                    );
                    $device->setImage($newFilename);
                } catch (FileException $e) {
                    // Handle exception if something happens during file upload
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_devices_index', [], Response::HTTP_SEE_OTHER);
        }

        // Check if user is an engineer and render appropriate template
        if ($this->isGranted('ROLE_ENGINEER')) {
            return $this->render('dashboardEnginieur/devices/edit.html.twig', [
                'device' => $device,
                'form' => $form,
            ]);
        }

        return $this->render('dashboardAdmin/devices/edit.html.twig', [
            'device' => $device,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_devices_delete', methods: ['POST'])]
    public function delete(Request $request, string $id, DevicesRepository $devicesRepository, EntityManagerInterface $entityManager): Response
    {
        $device = $devicesRepository->find($id);
        
        if (!$device) {
            throw $this->createNotFoundException(sprintf('Device with ID %s not found', $id));
        }
        
        if ($this->isCsrfTokenValid('delete'.$device->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($device);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_devices_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/count', name: 'app_devices_count', methods: ['GET'])]
    public function stat(DevicesRepository $devicesRepository):Response
    {
        try {
            $stats = $devicesRepository->CountByName();
            $totalDevices = array_sum(array_column($stats, 'count'));
            $percentages = [];

            foreach($stats as $stat) {
                $percentages[] = [
                    'name' => $stat['name'],
                    'percentage' => ($stat['count'] / $totalDevices) * 100
                ];
            }
            
            return $this->render('dashboardAdmin/dashboard.html.twig', [
                'stats' => $stats,
                'percentages' => $percentages,
            ]);
        }
        catch (\Exception $e) {
            $this->addFlash('error', 'Une erreur est survenue lors du calcul des statistiques.');
            return $this->redirectToRoute('app_devices_index');
        }
    }
}
