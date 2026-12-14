<?php

namespace App\Entity;

use App\Repository\ObjectifRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ObjectifRepository::class)]
class Objectif
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(max: 150, maxMessage: 'Le titre ne doit pas dépasser {{ limit }} caractères.')]
    private ?string $titre = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // true = l'objectif est atteint (compétence validée)
    #[ORM\Column]
    private bool $atteint = false;

    // Le sportif concerné par cet objectif
    #[ORM\ManyToOne(inversedBy: 'objectifs')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez un sportif.')]
    private ?Utilisateur $sportif = null;

    /**
     * Commentaires de l'animateur, du plus récent au plus ancien.
     *
     * @var Collection<int, CommentaireObjectif>
     */
    #[ORM\OneToMany(targetEntity: CommentaireObjectif::class, mappedBy: 'objectif', cascade: ['remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['creeLe' => 'DESC'])]
    private Collection $commentaires;

    public function __construct()
    {
        $this->commentaires = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function isAtteint(): bool
    {
        return $this->atteint;
    }

    public function setAtteint(bool $atteint): static
    {
        $this->atteint = $atteint;

        return $this;
    }

    public function getSportif(): ?Utilisateur
    {
        return $this->sportif;
    }

    public function setSportif(?Utilisateur $sportif): static
    {
        $this->sportif = $sportif;

        return $this;
    }

    /**
     * @return Collection<int, CommentaireObjectif>
     */
    public function getCommentaires(): Collection
    {
        return $this->commentaires;
    }
}