<?php

namespace App\Controller\Sportif;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/sportif', name: 'app_sportif_dashboard')]
    public function index(): Response
    {
        return $this->render('sportif/dashboard.html.twig');
    }
}