<?php

namespace App\Repository;

use App\Entity\Equipe;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Equipe>
 */
class EquipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Equipe::class);
    }

    /**
     * Toutes les équipes avec leurs membres, en une seule requête SQL.
     *
     * @return Equipe[]
     */
    public function findAllAvecMembres(): array
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.membres', 'm')
            ->addSelect('m')
            ->orderBy('e.nom', 'ASC')
            ->getQuery()
            ->getResult();
    }
}