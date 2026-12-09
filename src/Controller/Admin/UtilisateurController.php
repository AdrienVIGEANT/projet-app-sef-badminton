<?php

namespace App\Controller\Admin;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\CommentaireObjectif;
use App\Repository\CommentaireObjectifRepository;

#[Route('/admin/utilisateurs')]
class UtilisateurController extends AbstractController
{
    // Les deux types de comptes gérés ici : valeur dans l'URL => rôle Symfony
    private const ROLES_PAR_TYPE = [
        'sportif' => 'ROLE_SPORTIF',
        'animateur' => 'ROLE_ANIMATEUR',
    ];

    // Liste des adhérents (?type=sportif) ou des entraîneurs (?type=animateur)
    #[Route('', name: 'app_admin_utilisateur_index', methods: ['GET'])]
    public function index(Request $request, UtilisateurRepository $utilisateurRepository): Response
    {
        $type = $this->lireType($request);

        return $this->render('admin/utilisateur/index.html.twig', [
            'type' => $type,
            'utilisateurs' => $utilisateurRepository->findParRole(self::ROLES_PAR_TYPE[$type]),
        ]);
    }

    #[Route('/new', name: 'app_admin_utilisateur_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $type = $this->lireType($request);

        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'mot_de_passe_obligatoire' => true,
        ]);
        // Rôle présélectionné selon la liste d'où l'on vient
        $form->get('role')->setData(self::ROLES_PAR_TYPE[$type]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateur->setRoles([$form->get('role')->getData()]);
            // Le mot de passe est haché, jamais stocké en clair
            $utilisateur->setPassword(
                $passwordHasher->hashPassword($utilisateur, $form->get('plainPassword')->getData())
            );

            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Le compte de %s %s a été créé.', $utilisateur->getPrenom(), $utilisateur->getNom()));

            return $this->redirectToRoute('app_admin_utilisateur_index', ['type' => $this->typeDe($utilisateur)]);
        }

        return $this->render('admin/utilisateur/new.html.twig', [
            'form' => $form,
            'type' => $type,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_utilisateur_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        Utilisateur $utilisateur,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
    ): Response {
        $this->refuserSiAdmin($utilisateur);

        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'mot_de_passe_obligatoire' => false,
        ]);
        $form->get('role')->setData(self::ROLES_PAR_TYPE[$this->typeDe($utilisateur)]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateur->setRoles([$form->get('role')->getData()]);

            // Mot de passe changé seulement si un nouveau a été saisi
            $nouveauMotDePasse = $form->get('plainPassword')->getData();
            if ($nouveauMotDePasse) {
                $utilisateur->setPassword($passwordHasher->hashPassword($utilisateur, $nouveauMotDePasse));
            }

            $entityManager->flush();

            $this->addFlash('success', sprintf('Le compte de %s %s a été modifié.', $utilisateur->getPrenom(), $utilisateur->getNom()));

            return $this->redirectToRoute('app_admin_utilisateur_index', ['type' => $this->typeDe($utilisateur)]);
        }

        return $this->render('admin/utilisateur/edit.html.twig', [
            'form' => $form,
            'type' => $this->typeDe($utilisateur),
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_utilisateur_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        Request $request,
        Utilisateur $utilisateur,
        EntityManagerInterface $entityManager,
        CommentaireObjectifRepository $commentaireRepository,
    ): Response {
        $this->refuserSiAdmin($utilisateur);
        $type = $this->typeDe($utilisateur);

        // Le jeton CSRF vérifie que la demande vient bien de notre formulaire
        if ($this->isCsrfTokenValid('delete'.$utilisateur->getId(), $request->getPayload()->getString('_token'))) {
            $nomComplet = $utilisateur->getPrenom().' '.$utilisateur->getNom();

            // Commentaires écrits par ce compte (cas d'un animateur) : ils référencent son compte
            foreach ($commentaireRepository->findBy(['auteur' => $utilisateur]) as $commentaire) {
                $entityManager->remove($commentaire);
            }

            // Objectifs du compte (cas d'un sportif) : leurs commentaires partent avec eux
            foreach ($utilisateur->getObjectifs() as $objectif) {
                $entityManager->remove($objectif);
            }

            $entityManager->remove($utilisateur);
            $entityManager->flush();

            $this->addFlash('success', sprintf('Le compte de %s a été supprimé.', $nomComplet));
        }

        return $this->redirectToRoute('app_admin_utilisateur_index', ['type' => $type]);
    }

    /** Lit ?type= dans l'URL ; "sportif" par défaut si la valeur est absente ou inconnue. */
    private function lireType(Request $request): string
    {
        $type = $request->query->getString('type', 'sportif');

        return array_key_exists($type, self::ROLES_PAR_TYPE) ? $type : 'sportif';
    }

    /** Type de compte d'après les rôles de l'utilisateur. */
    private function typeDe(Utilisateur $utilisateur): string
    {
        return in_array('ROLE_ANIMATEUR', $utilisateur->getRoles(), true) ? 'animateur' : 'sportif';
    }

    /** Les comptes admin ne se gèrent pas depuis cette interface (page introuvable). */
    private function refuserSiAdmin(Utilisateur $utilisateur): void
    {
        if (in_array('ROLE_ADMIN', $utilisateur->getRoles(), true)) {
            throw $this->createNotFoundException();
        }
    }
}