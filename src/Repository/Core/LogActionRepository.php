<?php

namespace App\Repository\Core;

use App\Entity\Core\LogAction;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class LogActionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LogAction::class);
    }


    public function findRecentLogs(int $limit = 10)
    {
        return $this->createQueryBuilder('l.id')
            ->orderBy('l.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }


    /**
     * Récupère les logs avec des filtres pour le type d'opération, la catégorie, l'auteur et la pagination.
     */
    public function findFilteredLogs(
        ?string $operationType,
        ?string $category,
        ?string $author,
        int $limit = 100,
        int $page = 1
    ): array {
        $queryBuilder = $this->createQueryBuilder('l');

        // Filtrage par type d'opération
        if ($operationType) {
            $queryBuilder->andWhere('l.operationType = :operationType')
                ->setParameter('operationType', $operationType);
        }

        // Filtrage par catégorie
        if ($category) {
            $queryBuilder->andWhere('l.category = :category')
                ->setParameter('category', $category);
        }

        // Filtrage par auteur
        if ($author) {
            $queryBuilder->andWhere('l.author = :author')
                ->setParameter('author', $author);
        }

        // Pagination
        $offset = ($page - 1) * $limit;

        $queryBuilder->setMaxResults($limit)
            ->setFirstResult($offset)
            ->orderBy('l.createdAt', 'DESC');

        return $queryBuilder->getQuery()->getResult();
    }

    /**
     * Retourne le nombre total de logs filtrés par les critères de recherche
     */
    public function countFilteredLogs(
        ?string $operationType,
        ?string $category,
        ?string $author
    ): int {
        $queryBuilder = $this->createQueryBuilder('l')
            ->select('COUNT(l.id)');

        // Ajout des mêmes filtres
        if ($operationType) {
            $queryBuilder->andWhere('l.operationType = :operationType')
                ->setParameter('operationType', $operationType);
        }

        if ($category) {
            $queryBuilder->andWhere('l.category = :category')
                ->setParameter('category', $category);
        }

        if ($author) {
            $queryBuilder->andWhere('l.author = :author')
                ->setParameter('author', $author);
        }

        return (int) $queryBuilder->getQuery()->getSingleScalarResult();
    }





    //    /**
    //     * @return LogAction[] Returns an array of LogAction objects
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

    //    public function findOneBySomeField($value): ?LogAction
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
