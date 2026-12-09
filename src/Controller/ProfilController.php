<?php

namespace App\Controller;

use App\Entity\Objectif;
use App\Repository\ObjectifRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfilController extends AbstractController
{
    // Page /profil : accessible à tout utilisateur connecté
    #[Route('/profil', name: 'app_profil', methods: ['GET'])]
    public function index(ObjectifRepository $objectifRepository): Response
    {
        $estSportif = $this->isGranted('ROLE_SPORTIF');

        $objectifs = $estSportif
            ? $objectifRepository->findBy(['sportif' => $this->getUser()])
            : [];

        $nbTotal = count($objectifs);
        $nbAtteints = count(array_filter($objectifs, fn (Objectif $objectif) => $objectif->isAtteint()));
        // Part des objectifs atteints (compétences validées), en pourcentage
        $pourcentage = $nbTotal > 0 ? (int) round($nbAtteints / $nbTotal * 100) : 0;

        return $this->render('profil/index.html.twig', [
            'estSportif' => $estSportif,
            'nbTotal' => $nbTotal,
            'nbAtteints' => $nbAtteints,
            'pourcentage' => $pourcentage,
        ]);
    }
}