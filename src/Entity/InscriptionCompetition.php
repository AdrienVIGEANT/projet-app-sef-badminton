<?php

namespace App\Entity;

use App\Repository\InscriptionCompetitionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InscriptionCompetitionRepository::class)]
#[ORM\Table(
    name: 'inscription_competition',
    uniqueConstraints: [
        new ORM\UniqueConstraint(
            name: 'uniq_inscription_sportif_competition',
            columns: ['sportif_id', 'competition_id']
        )
    ]
)]
class InscriptionCompetition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $dateInscription;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $sportif = null;

    #[ORM\ManyToOne(targetEntity: Competition::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Competition $competition = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Utilisateur $inscritPar = null;

    public function __construct()
    {
        $this->dateInscription = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateInscription(): \DateTimeImmutable
    {
        return $this->dateInscription;
    }

    public function setDateInscription(\DateTimeImmutable $dateInscription): static
    {
        $this->dateInscription = $dateInscription;

        return $this;
    }

    public function getSportif(): ?Utilisateur
    {
        return $this->sportif;
    }

    public function setSportif(Utilisateur $sportif): static
    {
        $this->sportif = $sportif;

        return $this;
    }

    public function getCompetition(): ?Competition
    {
        return $this->competition;
    }

    public function setCompetition(Competition $competition): static
    {
        $this->competition = $competition;

        return $this;
    }

    public function getInscritPar(): ?Utilisateur
    {
        return $this->inscritPar;
    }

    public function setInscritPar(?Utilisateur $inscritPar): static
    {
        $this->inscritPar = $inscritPar;

        return $this;
    }
}
