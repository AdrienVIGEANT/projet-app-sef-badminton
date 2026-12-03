<?php

namespace App\Command;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:utilisateur:creer',
    description: 'Crée un utilisateur (admin, animateur ou sportif).'
)]
class CreerUtilisateurCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = trim((string) $io->ask('Adresse e-mail'));
        $prenom = trim((string) $io->ask('Prénom'));
        $nom = trim((string) $io->ask('Nom'));
        $motDePasse = (string) $io->askHidden('Mot de passe (8 caractères minimum)');
        $role = $io->choice('Rôle', ['ROLE_ADMIN', 'ROLE_ANIMATEUR', 'ROLE_SPORTIF'], 'ROLE_SPORTIF');

        if ($email === '' || $prenom === '' || $nom === '') {
            $io->error('L\'e-mail, le prénom et le nom sont obligatoires.');

            return Command::FAILURE;
        }

        if (mb_strlen($motDePasse) < 8) {
            $io->error('Le mot de passe doit contenir au moins 8 caractères.');

            return Command::FAILURE;
        }

        // Refuse un e-mail déjà utilisé
        if ($this->entityManager->getRepository(Utilisateur::class)->findOneBy(['email' => $email])) {
            $io->error('Un compte existe déjà avec cet e-mail.');

            return Command::FAILURE;
        }

        $utilisateur = new Utilisateur();
        $utilisateur->setEmail($email);
        $utilisateur->setPrenom($prenom);
        $utilisateur->setNom($nom);
        $utilisateur->setRoles([$role]);
        // Le mot de passe est haché, jamais stocké en clair
        $utilisateur->setPassword($this->passwordHasher->hashPassword($utilisateur, $motDePasse));

        $this->entityManager->persist($utilisateur);
        $this->entityManager->flush();

        $io->success(sprintf('Utilisateur %s créé avec le rôle %s.', $email, $role));

        return Command::SUCCESS;
    }
}