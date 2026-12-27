<?php

namespace App\Repository;

use App\Entity\International;
use App\Entity\Pays;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<International>
 */
class InternationalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, International::class);
    }

    public function findByCountryOrdered(Pays $pays): array
    {
        return $this->createQueryBuilder('i')
            ->where('i.pays = :pays')
            ->setParameter('pays', $pays)
            ->getQuery()
            ->getResult();
    }

    public function findWithCountry(int $id): ?International
    {
        return $this->createQueryBuilder('i')
            ->leftJoin('i.pays', 'p')
            ->addSelect('p')
            ->where('i.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * @return International[]
     */
    public function search(?string $text): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.pays', 'p')
            ->addSelect('p');

        if (!empty(trim($text))) {
            $qb->where('i.nomEtud LIKE :text')
                ->orWhere('i.pnomEtud LIKE :text')
                ->orWhere('p.nomPays LIKE :text')
                ->setParameter('text', '%'.$text.'%');
        }

        $qb->orderBy('i.nomEtud', 'ASC')
            ->addOrderBy('i.pnomEtud', 'ASC');

        return $qb->getQuery()->getResult();
    }

    //    /**
    //     * @return International[] Returns an array of International objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('i.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?International
    //    {
    //        return $this->createQueryBuilder('i')
    //            ->andWhere('i.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
