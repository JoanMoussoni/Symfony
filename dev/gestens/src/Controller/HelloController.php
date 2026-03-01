<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HelloController extends AbstractController
{
    #[Route('/', name: 'Message')]
    public function index(): Response
    {
        return new response("Le message");
    }
    #[Route('/mes', name: 'Test')]
    public function ind(): Response
    {
        return new response("le deuxieme message");
    }
    #[Route('/hello', name: 'app_hello')]
    public function hello(): Response
    {
        return $this->render('hello/index.html.twig', [
            'controller_name' => 'HelloController',
        ]);
    }
    #[Route('/test', name: 'Test2')]
    public function test(): Response
    {
        return $this->render('hello/hello.html.twig', [
            'controller_name'=>'HelloController',
        ]);
    }

}
