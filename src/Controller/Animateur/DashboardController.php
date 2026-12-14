<?php

namespace App\Controller\Animateur;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/animateur', name: 'app_animateur_dashboard')]
    public function index(): Response
    {
        return $this->render('animateur/dashboard.html.twig');
    }
}