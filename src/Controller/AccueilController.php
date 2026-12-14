<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AccueilController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        // Pas connecté : direction la page de connexion
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('app_admin_dashboard');
        }

        if ($this->isGranted('ROLE_ANIMATEUR')) {
            return $this->redirectToRoute('app_animateur_dashboard');
        }

        if ($this->isGranted('ROLE_SPORTIF')) {
            return $this->redirectToRoute('app_sportif_dashboard');
        }

        throw $this->createAccessDeniedException('Aucun rôle valide associé à ce compte.');
    }
}