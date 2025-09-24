<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LogInPageController extends AbstractController
{
    #[Route('/log/in/page', name: 'app_log_in_page')]
    public function index(): Response
    {
        return $this->render('log_in_page/index.html.twig', [
            'controller_name' => 'LogInPageController',
        ]);
    }
}
