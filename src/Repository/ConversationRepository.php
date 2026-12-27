<?php

namespace App\Repository;

use App\Entity\Conversation;
use App\Entity\Message;
use App\Entity\Utilisateur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Conversation>
 */
class ConversationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Conversation::class);
    }

    public function findForUser(Utilisateur $user): array
    {
        return $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->where('p = :user')
            ->setParameter('user', $user)
            ->orderBy('c.pinned', 'DESC')
            ->addOrderBy('c.lastMessageAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getOrCreateConversationBetween(Utilisateur $user1, Utilisateur $user2): Conversation
    {
        $qb = $this->createQueryBuilder('c')
            ->innerJoin('c.participants', 'p')
            ->where(':user1 MEMBER OF c.participants')
            ->andWhere(':user2 MEMBER OF c.participants')
            ->andWhere('c.isGroup = false')
            ->setParameter('user1', $user1)
            ->setParameter('user2', $user2)
            ->getQuery()
            ->getOneOrNullResult();

        if ($qb) {
            return $qb; // conversation existante
        }

        // Sinon, créer une nouvelle conversation
        $conversation = new Conversation();
        $conversation->getParticipants()->add($user1);
        $conversation->getParticipants()->add($user2);
        $conversation->setIsGroup(false);

        $em = $this->getEntityManager();
        $em->persist($conversation);
        $em->flush();

        return $conversation;
    }

    public function getLastMessage(Conversation $conversation): ?Message
    {
        return $this->getEntityManager()
            ->getRepository(Message::class)
            ->createQueryBuilder('m')
            ->where('m.conversation = :conversation')
            ->setParameter('conversation', $conversation)
            ->orderBy('m.dateEnvoi', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    //    /**
    //     * @return Conversation[] Returns an array of Conversation objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Conversation
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
