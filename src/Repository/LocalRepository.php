<?php

namespace App\Repository;

use App\Entity\Local;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Local>
 */
class LocalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Local::class);
    }

    /**
     * @return Local[]
     */
    public function search(?string $text): array
    {
        $qb = $this->createQueryBuilder('l');

        if (!empty(trim($text))) {
            $qb->where('l.nomEtud LIKE :text')
                ->orWhere('l.pnomEtud LIKE :text')
                ->setParameter('text', '%'.$text.'%');
        }

        $qb->orderBy('l.nomEtud', 'ASC')
            ->addOrderBy('l.pnomEtud', 'ASC');

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return Local[] Returns an array of Local objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('l.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Local
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
