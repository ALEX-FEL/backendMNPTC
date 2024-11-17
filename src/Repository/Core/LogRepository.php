<?php

namespace App\Repository\Core;

use App\Entity\Core\Log;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Log>
 */
class LogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Log::class);
    }

    // public function findByFilters(array $filters, ?string $startDate, ?string $endDate, int $page = 1, int $limit = 10)
    // {
    //     $qb = $this->createQueryBuilder('l');

    //     if (!empty($filters['level'])) {
    //         $qb->andWhere('l.level = :level')->setParameter('level', $filters['level']);
    //     }

    //     if (!empty($filters['user'])) {
    //         $qb->andWhere('l.user = :user')->setParameter('user', $filters['user']);
    //     }

    //     if ($startDate) {
    //         $qb->andWhere('l.createdAt >= :startDate')->setParameter('startDate', new \DateTime($startDate));
    //     }

    //     if ($endDate) {
    //         $qb->andWhere('l.createdAt <= :endDate')->setParameter('endDate', new \DateTime($endDate));
    //     }

    //     $qb->orderBy('l.id', 'DESC')
    //     ->setFirstResult(($page - 1) * $limit) // Calcul de l'offset
    //     ->setMaxResults($limit);              // Nombre de résultats par page

    //     return $qb->getQuery()->getResult();
    // }

    // public function findByFilters(array $filters, ?string $startDate, ?string $endDate)
    // {
    //     $qb = $this->createQueryBuilder('l');

    //     if (!empty($filters['level'])) {
    //         $qb->andWhere('l.level = :level')->setParameter('level', $filters['level']);
    //     }

    //     if (!empty($filters['user'])) {
    //         $qb->andWhere('l.user = :user')->setParameter('user', $filters['user']);
    //     }

    //     if ($startDate) {
    //         $qb->andWhere('l.createdAt >= :startDate')->setParameter('startDate', new \DateTime($startDate));
    //     }

    //     if ($endDate) {
    //         $qb->andWhere('l.createdAt <= :endDate')->setParameter('endDate', new \DateTime($endDate));
    //     }

    //     return $qb->orderBy('l.id', 'DESC')->getQuery()->getResult();
    // }

//    /**
//     * @return Log[] Returns an array of Log objects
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

//    public function findOneBySomeField($value): ?Log
//    {
//        return $this->createQueryBuilder('l')
//            ->andWhere('l.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
