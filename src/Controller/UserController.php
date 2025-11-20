<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use App\Repository\DevicesRepository;
use App\Repository\InterRepository;
use App\Repository\VlanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

#[Route('/user')]
final class UserController extends AbstractController
{   
        #[Route('/dashbord', name: 'app_dashbord')]
    public function dashboard(DevicesRepository $devicesRepository, InterRepository $interRepository, VlanRepository $vlanRepository): Response
    {
        try {
            // Device statistics by status
            $deviceStats = $devicesRepository->CountByStatus();
            $devicePercentages = $devicesRepository->CountByStatusPercentage();

            // Interface statistics by status
            $interStats = $interRepository->CountByStatus();
            $interPercentages = $interRepository->CountByStatusPercentage();

            // VLAN statistics by name
            $vlanStats = $vlanRepository->CountByName();
            $vlanPercentages = $vlanRepository->CountByNamePercentage();
            
            return $this->render('dashboardAdmin/dashboard.html.twig', [
                'controller_name' => 'UserController',
                'stats' => $deviceStats,
                'percentages' => $devicePercentages,
                'interPercentages' => $interPercentages,
                'vlanPercentages' => $vlanPercentages,
                'deviceStatusData' => $deviceStats,
                'interfaceStatusData' => $interStats,
            ]);
        }
        catch (\Exception $e) {
            return $this->render('dashboardAdmin/dashboard.html.twig', [
                'controller_name' => 'UserController',
                'stats' => [],
                'percentages' => [],
                'interPercentages' => [],
                'vlanPercentages' => [],
                'deviceStatusData' => [],
                'interfaceStatusData' => [],
            ]);
        }
    }
       


    #[Route(name: 'app_user_index', methods: ['GET'])]
    public function index(UserRepository $userRepository): Response
    {
        return $this->render('dashboardAdmin/users.html.twig', [
            'users' => $userRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $errors = [];
        
        if ($request->isMethod('POST')) {
            $nom = $request->request->get('nom');
            $prenom = $request->request->get('prenom');
            $email = $request->request->get('email');
            $mdp = $request->request->get('mdp');
           // $mdp = password_hash($mdp, PASSWORD_BCRYPT); // Hashing the password
            $roles = $request->request->get('roles'); // Default role if not set
            
            // Validation manuelle
            if (empty($nom)) {
                $errors[] = "Le nom est requis.";
            } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s\-]+$/", $nom)) {
                $errors[] = "Le nom ne doit contenir que des lettres.";
            }
            
            if (empty($prenom)) {
                $errors[] = "Le prénom est requis.";
            } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s\-]+$/", $prenom)) {
                $errors[] = "Le prénom ne doit contenir que des lettres.";
            }
            
            if (empty($email)) {
                $errors[] = "L'email est requis.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "L'email n'est pas valide.";
            } elseif (!preg_match('/@gmail\.com$/', $email)) {
                $errors[] = "L'email doit être une adresse Gmail.";
            }
            
            if (empty($mdp)) {
                $errors[] = "Le mot de passe est requis.";
            } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $mdp)) {
                $errors[] = "Le mot de passe doit contenir au moins un caractère spécial.";
            }
            
            if (empty($errors)) {
                $user = new User();
                $user->setNom($nom);
                $user->setPrenom($prenom);
                $user->setEmail($email);
                $hashedPassword = $passwordHasher->hashPassword($user, $mdp);
                $user->setPassword($hashedPassword);
                $user->setRoles($roles ? [$roles] : ['ROLE_USER']); // Set default role if not provided
                
                $entityManager->persist($user);
                $entityManager->flush();

                return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('user/new.html.twig', [
            'user' => new User(),
            'errors' => $errors ?? [],
        ]);
    }



    #[Route('/signup', name: 'app_user_signup', methods: ['GET', 'POST'])]
    public function signiup(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $errors = [];
        
        if ($request->isMethod('POST')) {
            $nom = $request->request->get('nom');
            $prenom = $request->request->get('prenom');
            $email = $request->request->get('email');
            $mdp = $request->request->get('mdp');
            $roles = $request->request->get('roles'); // Default role if not set
            
            // Validation manuelle
            if (empty($nom)) {
                $errors[] = "Le nom est requis.";
            } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s\-]+$/", $nom)) {
                $errors[] = "Le nom ne doit contenir que des lettres.";
            }
            
            if (empty($prenom)) {
                $errors[] = "Le prénom est requis.";
            } elseif (!preg_match("/^[a-zA-ZÀ-ÿ\s\-]+$/", $prenom)) {
                $errors[] = "Le prénom ne doit contenir que des lettres.";
            }
            
            if (empty($email)) {
                $errors[] = "L'email est requis.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "L'email n'est pas valide.";
            } elseif (!preg_match('/@gmail\.com$/', $email)) {
                $errors[] = "L'email doit être une adresse Gmail.";
            }
            
            if (empty($mdp)) {
                $errors[] = "Le mot de passe est requis.";
            } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $mdp)) {
                $errors[] = "Le mot de passe doit contenir au moins un caractère spécial.";
            }
            
            if (empty($errors)) {
                $user = new User();
                $user->setNom($nom);
                $user->setPrenom($prenom);
                $user->setEmail($email);
                $hashedPassword = $passwordHasher->hashPassword($user, $mdp);
                $user->setPassword($hashedPassword); // Grâce à l'alias
                $user->setRoles($roles ? [$roles] : ['ROLE_USER']); // Set default role if not provided
                
                $entityManager->persist($user);
                $entityManager->flush();

                return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
            }
        }

        return $this->render('user/signnup.html.twig', [
            'user' => new User(),
            'errors' => $errors ?? [],
        ]);
    }

    #[Route('/{id<\d+>}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('user/edit.html.twig', [
            'user' => $user,
            'form' => $form,
        ]);
    }

    #[Route('/{id<\d+>}', name: 'app_user_delete', methods: ['POST'])]
    public function delete(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_user_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id<\d+>}', name: 'app_user_show', methods: ['GET'])]
    public function show(User $user): Response
    {
        return $this->render('user/show.html.twig', [
            'user' => $user,
        ]);
    }



    #[Route('/signin', name: 'app_user_signin', methods: ['GET', 'POST'])]
    public function signin(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher, DevicesRepository $devicesRepository, InterRepository $interRepository, VlanRepository $vlanRepository): Response
    {
        $error = null;
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $mdp = $request->request->get('mdp');
            $user = $userRepository->findOneBy(['email' => $email]);
            if ($user) {
                $hashedPassword = $user->getPassword();
                if ($passwordHasher->isPasswordValid($user, $mdp)) {
                    try {
                        // Device statistics by status
                        $deviceStats = $devicesRepository->CountByStatus();
                        $devicePercentages = $devicesRepository->CountByStatusPercentage();

                        // Interface statistics by status
                        $interStats = $interRepository->CountByStatus();
                        $interPercentages = $interRepository->CountByStatusPercentage();

                        // VLAN statistics by name
                        $vlanStats = $vlanRepository->CountByName();
                        $vlanPercentages = $vlanRepository->CountByNamePercentage();
                        
                        return $this->render('dashboardAdmin/dashboard.html.twig', [
                            'user' => $user,
                            'stats' => $deviceStats,
                            'percentages' => $devicePercentages,
                            'interPercentages' => $interPercentages,
                            'vlanPercentages' => $vlanPercentages,
                            'deviceStatusData' => $deviceStats,
                            'interfaceStatusData' => $interStats,
                        ]);
                    }
                    catch (\Exception $e) {
                        return $this->render('dashboardAdmin/dashboard.html.twig', [
                            'user' => $user,
                            'stats' => [],
                            'percentages' => [],
                            'interPercentages' => [],
                            'vlanPercentages' => [],
                            'deviceStatusData' => [],
                            'interfaceStatusData' => [],
                        ]);
                    }
                } else {
                    $error = 'Email ou mot de passe incorrect';
                }
            } else {
                $error = 'Email ou mot de passe incorrect';
            }
        }
        return $this->render('user/signin.html.twig', [
            'error' => $error,
        ]);
    }
    #[Route('/login', name: 'app_user_login', methods: ['GET', 'POST'])]
public function login(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $passwordHasher, TokenStorageInterface $tokenStorage): Response
{
    // Si l'utilisateur est déjà connecté, redirection selon rôle
    if ($this->getUser()) {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_dashbord');
        } elseif ($this->isGranted('ROLE_ENGINEER')) {
            return $this->redirectToRoute('app_dashbordEngenieur');
        } elseif ($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('app_home');
        }
    }

    $error = null;

    if ($request->isMethod('POST')) {
        $email = $request->request->get('email');
        $mdp = $request->request->get('mdp');

        $user = $userRepository->findOneBy(['email' => $email]);

        if ($user && $passwordHasher->isPasswordValid($user, $mdp)) {
            // Connexion manuelle
            $token = new UsernamePasswordToken(
                $user,
                'main',
                $user->getRoles()
            );
            $tokenStorage->setToken($token);
            $request->getSession()->set('_security_main', serialize($token));

            // Redirection selon rôle
            if (in_array('ROLE_ADMIN', $user->getRoles())) {
                return $this->redirectToRoute('app_dashbord');
            } elseif (in_array('ROLE_ENGINEER', $user->getRoles())) {
                return $this->redirectToRoute('app_dashbordEngenieur');
            } elseif (in_array('ROLE_USER', $user->getRoles())) {
                return $this->redirectToRoute('app_home');
            }
        } else {
            $error = 'Email ou mot de passe incorrect';
        }
    }

    return $this->render('user/login.html.twig', [
        'error' => $error,
    ]);
}



    /////////////////////////////////////ENGINEUR/////////////////////////////
      #[Route('/dashbordEngenieur', name: 'app_dashbordEngenieur')]
    public function dashboardEngenieur(DevicesRepository $devicesRepository, InterRepository $interRepository, VlanRepository $vlanRepository): Response
    {
        try {
            // Device statistics by status
            $deviceStats = $devicesRepository->CountByStatus();
            $devicePercentages = $devicesRepository->CountByStatusPercentage();

            // Interface statistics by status
            $interStats = $interRepository->CountByStatus();
            $interPercentages = $interRepository->CountByStatusPercentage();

            // VLAN statistics by name
            $vlanStats = $vlanRepository->CountByName();
            $vlanPercentages = $vlanRepository->CountByNamePercentage();
            
            return $this->render('dashboardEnginieur/dashboard.html.twig', [
                'controller_name' => 'UserController',
                'stats' => $deviceStats,
                'percentages' => $devicePercentages,
                'interPercentages' => $interPercentages,
                'vlanPercentages' => $vlanPercentages,
                'deviceStatusData' => $deviceStats,
                'interfaceStatusData' => $interStats,
            ]);
        }
        catch (\Exception $e) {
            return $this->render('dashboardEnginieur/dashboard.html.twig', [
                'controller_name' => 'UserController',
                'stats' => [],
                'percentages' => [],
                'interPercentages' => [],
                'vlanPercentages' => [],
                'deviceStatusData' => [],
                'interfaceStatusData' => [],
            ]);
        }
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): Response
    {
        // This method can be blank - it will be intercepted by the logout key on your firewall
        throw new \Exception('This method can be blank - it will be intercepted by the logout key on your firewall');
    }


    #[Route('/home', name: 'app_home')]
    public function test(\Symfony\Component\HttpFoundation\Request $request, DevicesRepository $devicesRepository): Response
    {
        $latestDevice = $devicesRepository->findOneBy([], ['id' => 'DESC']);
        $latestId = $latestDevice ? $latestDevice->getId() : 0;

        $session = $request->getSession();
        $lastSeenId = (int) $session->get('last_seen_device_id', 0);
        $hasNewDevices = $latestId > $lastSeenId;
        $newDevicesCount = $hasNewDevices ? max(0, $latestId - $lastSeenId) : 0;
        // Update session to mark latest seen
        $session->set('last_seen_device_id', $latestId);

        return $this->render('viewer\home.html.twig', [
            'controller_name' => 'UserController',
            'hasNewDevices' => $hasNewDevices,
            'newDevicesCount' => $newDevicesCount,
        ]);
    }
}
