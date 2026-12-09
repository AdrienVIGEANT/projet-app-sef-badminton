<?php

namespace App\Controller\Animateur;

use App\Entity\Equipe;
use App\Form\EquipeType;
use App\Repository\EquipeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/animateur/equipes')]
class EquipeController extends AbstractController
{
    #[Route('', name: 'app_animateur_equipe_index', methods: ['GET'])]
    public function index(EquipeRepository $equipeRepository): Response
    {
        return $this->render('animateur/equipe/index.html.twig', [
            'equipes' => $equipeRepository->findAllAvecMembres(),
        ]);
    }

    #[Route('/new', name: 'app_animateur_equipe_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $equipe = new Equipe();
        $form = $this->createForm(EquipeType::class, $equipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($equipe);
            $entityManager->flush();

            $this->addFlash('success', sprintf('L\'équipe « %s » a été créée.', $equipe->getNom()));

            return $this->redirectToRoute('app_animateur_equipe_index');
        }

        return $this->render('animateur/equipe/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_animateur_equipe_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Equipe $equipe, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EquipeType::class, $equipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', sprintf('L\'équipe « %s » a été modifiée.', $equipe->getNom()));

            return $this->redirectToRoute('app_animateur_equipe_index');
        }

        return $this->render('animateur/equipe/edit.html.twig', [
            'equipe' => $equipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_animateur_equipe_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Equipe $equipe, EntityManagerInterface $entityManager): Response
    {
        // Le jeton CSRF vérifie que la demande vient bien de notre formulaire
        if ($this->isCsrfTokenValid('delete_equipe'.$equipe->getId(), $request->getPayload()->getString('_token'))) {
            $nom = $equipe->getNom();

            // Supprimer l'équipe ne supprime pas les sportifs : seule la liaison disparaît
            $entityManager->remove($equipe);
            $entityManager->flush();

            $this->addFlash('success', sprintf('L\'équipe « %s » a été supprimée.', $nom));
        }

        return $this->redirectToRoute('app_animateur_equipe_index');
    }
}