<?php

namespace App\Repository;

use App\Entity\Pays;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pays>
 */
class PaysRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pays::class);
    }

    public function findAllOrderedByNameWithCountryCount(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c AS country, COUNT(s.id) AS studentCount')
            ->leftJoin('c.etudInternationals', 's')
            ->groupBy('c.id')
            ->having('COUNT(s.id) > 0')
            ->orderBy('studentCount', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
