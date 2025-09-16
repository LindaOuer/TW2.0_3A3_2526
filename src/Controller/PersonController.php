<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/person')]
final class PersonController extends AbstractController
{
    #[Route('', name: 'app_person')]
    public function index(): Response
    {
        return $this->render('person/index.html.twig', [
            'name' => '3A3',
        ]);
    }

    #[Route('/hello', name: 'app_person_hello')]
    public function hello(): Response
    {
        return new Response('Hello from PersonController!');
    }

    #[Route('/hi/{name}', name: 'person_hi')]
    public function greetings($name): Response
    {
        return $this->render('person/greetings.html.twig', [
            'n' => $name,
        ]);
    }
}
