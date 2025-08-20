<?php

namespace App\Repository\Core;

use App\Entity\Core\Notification;
use App\Entity\Core\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    public function findByUser(User $user, bool $unreadOnly = false): array
    {
        $qb = $this->createQueryBuilder('n')
            ->where('n.user = :user')
            ->setParameter('user', $user)
            ->orderBy('n.createdAt', 'DESC');

        if ($unreadOnly) {
            $qb->andWhere('n.isRead = :isRead')
               ->setParameter('isRead', false);
        }

        return $qb->getQuery()->getResult();
    }

    public function findByUserWithPagination(User $user, bool $unreadOnly, int $page, int $limit): array
    {
        $qb = $this->createQueryBuilder('n')
            ->where('n.user = :user')
            ->setParameter('user', $user)
            ->orderBy('n.createdAt', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit);

        if ($unreadOnly) {
            $qb->andWhere('n.isRead = :isRead')
               ->setParameter('isRead', false);
        }

        return $qb->getQuery()->getResult();
    }

    public function countByUser(User $user, bool $unreadOnly): int
    {
        $qb = $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->where('n.user = :user')
            ->setParameter('user', $user);

        if ($unreadOnly) {
            $qb->andWhere('n.isRead = :isRead')
               ->setParameter('isRead', false);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function markAllAsReadForUser(User $user): int
    {
        return $this->createQueryBuilder('n')
            ->update()
            ->set('n.isRead', ':isRead')
            ->where('n.user = :user')
            ->andWhere('n.isRead = :false')
            ->setParameter('isRead', true)
            ->setParameter('user', $user)
            ->setParameter('false', false)
            ->getQuery()
            ->execute();
    }
}