<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ServiceController extends AbstractController
{
    #[Route('/service', name: 'app_service')]
    public function index(): Response
    {
        return $this->render('service/index.html.twig', [
            'controller_name' => 'ServiceController',
        ]);
    }

    #[Route('/service/{name}', name: 'show_service')]
    public function showService(string $name): Response
    {
        // You can now use the $name variable in your response
        return new Response("Service name is: " . $name);
    }

     #[Route('/go', name: 'go_to_index')]
    public function goToIndex(): Response
    {
        // Redirect to the "index" method in HomeController
        // which has the route name "app_home"
        return $this->redirectToRoute('app_home');
    }
}
