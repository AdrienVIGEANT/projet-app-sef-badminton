<?php

namespace App\Repository;

use App\Entity\InscriptionCompetition;
use App\Entity\Competition;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<InscriptionCompetition>
 */
class InscriptionCompetitionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, InscriptionCompetition::class);
    }

    /**
     * Retourne les inscriptions d'une compétition.
     *
     * @return InscriptionCompetition[]
     */
    public function findByCompetition(Competition $competition): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.sportif', 's')
            ->addSelect('s')
            ->where('i.competition = :competition')
            ->setParameter('competition', $competition)
            ->orderBy('s.nom', 'ASC')
            ->addOrderBy('s.prenom', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Retourne les inscriptions d'un sportif.
     *
     * @return InscriptionCompetition[]
     */
    public function findBySportif(Utilisateur $sportif): array
    {
        return $this->createQueryBuilder('i')
            ->join('i.competition', 'c')
            ->addSelect('c')
            ->where('i.sportif = :sportif')
            ->setParameter('sportif', $sportif)
            ->orderBy('c.dateCompetition', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
