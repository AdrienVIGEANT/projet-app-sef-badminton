<?php

namespace App\Controller\Sportif;

use App\Entity\Utilisateur;
use App\Repository\InscriptionCompetitionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/sportif', name: 'app_sportif_dashboard')]
    public function index(
        InscriptionCompetitionRepository $inscriptionRepository
    ): Response {
        $sportif = $this->getUser();

        if (!$sportif instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }
        return $this->render('sportif/dashboard.html.twig', [
            'inscriptions' => $inscriptionRepository->findBySportif($sportif),
        ]);
    }
}
