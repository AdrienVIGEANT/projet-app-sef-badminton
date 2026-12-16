<?php

namespace App\Controller\Animateur;

use App\Entity\Competition;
use App\Entity\InscriptionCompetition;
use App\Entity\Utilisateur;
use App\Repository\CompetitionRepository;
use App\Repository\InscriptionCompetitionRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/animateur/inscriptions-competitions')]
class InscriptionCompetitionController extends AbstractController
{
    #[Route('', name: 'app_animateur_inscription_index', methods: ['GET'])]
    public function index(CompetitionRepository $competitionRepository): Response
    {
        return $this->render('animateur/inscription_competition/index.html.twig', [
            'competitions' => $competitionRepository->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_animateur_inscription_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(
        Competition $competition,
        InscriptionCompetitionRepository $inscriptionRepository,
        UtilisateurRepository $utilisateurRepository
    ): Response {
        return $this->render('animateur/inscription_competition/show.html.twig', [
            'competition' => $competition,
            'inscriptions' => $inscriptionRepository->findByCompetition($competition),
            'sportifs' => $utilisateurRepository->findSportifs(),
        ]);
    }

    #[Route('/{id}/exporter', name: 'app_animateur_inscription_export', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function exporter(
        Competition $competition,
        InscriptionCompetitionRepository $inscriptionRepository
    ): Response {
        $inscriptions = $inscriptionRepository->findByCompetition($competition);

        // Création du fichier CSV en mémoire
        $fichier = fopen('php://temp', 'r+');

        // BOM UTF-8 pour que les accents soient correctement lus par Excel
        fwrite($fichier, "\xEF\xBB\xBF");

        // En-têtes du tableau
        fputcsv($fichier, [
            'Prénom',
            'Nom',
            'Date d\'inscription',
            'Inscrit par'
        ], ';', '"', '\\');

        // Ajout des participants
        foreach ($inscriptions as $inscription) {
            $sportif = $inscription->getSportif();
            $animateur = $inscription->getInscritPar();

            fputcsv($fichier, [
                $sportif->getPrenom(),
                $sportif->getNom(),
                $inscription->getDateInscription()->format('d/m/Y H:i'),
                $animateur
                    ? $animateur->getPrenom().' '.$animateur->getNom()
                    : 'Ancien animateur'
            ], ';', '"', '\\');
        }

        rewind($fichier);
        $contenu = stream_get_contents($fichier);
        fclose($fichier);

        return new Response($contenu, Response::HTTP_OK, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="participants-competition-'.$competition->getId().'.csv"',
        ]);
    }

    #[Route('/{id}/inscrire', name: 'app_animateur_inscription_add', methods: ['POST'])]
    public function inscrire(
        Competition $competition,
        Request $request,
        UtilisateurRepository $utilisateurRepository,
        InscriptionCompetitionRepository $inscriptionRepository,
        EntityManagerInterface $entityManager
    ): Response {
        if (!$this->isCsrfTokenValid(
            'inscrire_sportif_'.$competition->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $sportifId = $request->getPayload()->getInt('sportif_id');
        $sportif = $utilisateurRepository->find($sportifId);

        if (!$sportif || !in_array('ROLE_SPORTIF', $sportif->getRoles(), true)) {
            $this->addFlash('error', 'Le sportif sélectionné est invalide.');

            return $this->redirectToRoute('app_animateur_inscription_show', [
                'id' => $competition->getId(),
            ]);
        }

        $inscriptionExistante = $inscriptionRepository->findOneBy([
            'sportif' => $sportif,
            'competition' => $competition,
        ]);

        if ($inscriptionExistante) {
            $this->addFlash('error', 'Ce sportif est déjà inscrit à cette compétition.');

            return $this->redirectToRoute('app_animateur_inscription_show', [
                'id' => $competition->getId(),
            ]);
        }

        $animateur = $this->getUser();

        if (!$animateur instanceof Utilisateur) {
            throw $this->createAccessDeniedException();
        }

        $inscription = new InscriptionCompetition();
        $inscription->setSportif($sportif);
        $inscription->setCompetition($competition);
        $inscription->setInscritPar($animateur);

        $entityManager->persist($inscription);
        $entityManager->flush();

        $this->addFlash('success', sprintf(
            '%s %s a été inscrit à la compétition.',
            $sportif->getPrenom(),
            $sportif->getNom()
        ));

        return $this->redirectToRoute('app_animateur_inscription_show', [
            'id' => $competition->getId(),
        ]);
    }

    #[Route('/inscription/{id}/supprimer', name: 'app_animateur_inscription_delete', methods: ['POST'])]
    public function supprimer(
        InscriptionCompetition $inscription,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $competition = $inscription->getCompetition();

        if (!$this->isCsrfTokenValid(
            'supprimer_inscription_'.$inscription->getId(),
            $request->getPayload()->getString('_token')
        )) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $entityManager->remove($inscription);
        $entityManager->flush();

        $this->addFlash('success', 'L’inscription a été supprimée.');

        return $this->redirectToRoute('app_animateur_inscription_show', [
            'id' => $competition->getId(),
        ]);
    }
}
