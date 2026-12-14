<?php

namespace App\Controller\Animateur;

use App\Entity\CommentaireObjectif;
use App\Entity\Objectif;
use App\Entity\Utilisateur;
use App\Form\CommentaireObjectifType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CommentaireController extends AbstractController
{
    // Page d'un objectif : liste des commentaires + formulaire pour en ajouter un
    #[Route('/animateur/objectifs/{id}/commentaires', name: 'app_animateur_objectif_commentaires', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function index(Request $request, Objectif $objectif, EntityManagerInterface $entityManager): Response
    {
        $auteur = $this->getUser();
        if (!$auteur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        $commentaire = new CommentaireObjectif();
        $form = $this->createForm(CommentaireObjectifType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // L'objectif et l'auteur ne viennent pas du formulaire : on les renseigne ici
            $commentaire->setObjectif($objectif);
            $commentaire->setAuteur($auteur);

            $entityManager->persist($commentaire);
            $entityManager->flush();

            $this->addFlash('success', 'Commentaire ajouté.');

            return $this->redirectToRoute('app_animateur_objectif_commentaires', ['id' => $objectif->getId()]);
        }

        return $this->render('animateur/objectif/commentaires.html.twig', [
            'objectif' => $objectif,
            'form' => $form,
        ]);
    }

    // Un animateur ne peut supprimer que ses propres commentaires
    #[Route('/animateur/commentaires/{id}/delete', name: 'app_animateur_commentaire_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, CommentaireObjectif $commentaire, EntityManagerInterface $entityManager): Response
    {
        $utilisateur = $this->getUser();
        if (!$utilisateur instanceof Utilisateur || $commentaire->getAuteur()?->getId() !== $utilisateur->getId()) {
            throw $this->createAccessDeniedException('Vous ne pouvez supprimer que vos propres commentaires.');
        }

        $idObjectif = $commentaire->getObjectif()->getId();

        // Le jeton CSRF vérifie que la demande vient bien de notre formulaire
        if ($this->isCsrfTokenValid('delete_commentaire'.$commentaire->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($commentaire);
            $entityManager->flush();

            $this->addFlash('success', 'Commentaire supprimé.');
        }

        return $this->redirectToRoute('app_animateur_objectif_commentaires', ['id' => $idObjectif]);
    }
}