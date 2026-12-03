<?php

namespace App\Controller\Sportif;

use App\Entity\Objectif;
use App\Repository\ObjectifRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ObjectifController extends AbstractController
{
    // Page /objectifs : un sportif ne voit que SES objectifs
    #[Route('/objectifs', name: 'app_objectifs', methods: ['GET'])]
    public function index(ObjectifRepository $objectifRepository): Response
    {
        $objectifs = $objectifRepository->findBy(
            ['sportif' => $this->getUser()],
            ['id' => 'DESC']
        );

        $nbAtteints = count(array_filter(
            $objectifs,
            fn (Objectif $objectif) => $objectif->isAtteint()
        ));

        return $this->render('sportif/objectifs.html.twig', [
            'objectifs' => $objectifs,
            'nbAtteints' => $nbAtteints,
        ]);
    }
}