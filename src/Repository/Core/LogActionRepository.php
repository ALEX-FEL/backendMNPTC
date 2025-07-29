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
        return $this->createQueryBuilder('l')
            ->where('l.entitiesData IS NOT NULL')
            ->orderBy('l.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findfiveRecentLogs(int $limit = 5)
    {
        return $this->createQueryBuilder('l')
            ->where('l.entitiesData IS NOT NULL')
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
        int $page = 1,
        bool $countOnly = false
    ) {
        $queryBuilder = $this->createQueryBuilder('l')
            ->leftJoin('l.entitiesData', 'e') // Ajouter une jointure sur les entités liées
            ->addSelect('e') // Sélectionner les entités liées également
            ->where('l.entitiesData IS NOT NULL'); // Correction de `not null`

        // Appliquer les filtres

        // Filtrer par type d'opération dans le champ requestData (en supposant que le champ body.typeOperation existe)
        if ($operationType) {
            $queryBuilder->andWhere('JSON_EXTRACT(l.requestData, "$.actionType") = :operationType')
                ->setParameter('operationType', $operationType);
        }

        // Filtrer par catégorie dans le champ requestData (en supposant que le champ body.category existe)
        if ($category) {
            $queryBuilder->andWhere('JSON_EXTRACT(l.entitiesData, "$.category") = :category')
                ->setParameter('category', $category);
        }

        // Filtrer par auteur (en supposant que l'auteur est une propriété directe de l'entité Log)
        if ($author) {
            $queryBuilder->andWhere('l.author = :author')
                ->setParameter('author', $author);
        }

        // Si countOnly est vrai, on ne retourne que le nombre de logs
        if ($countOnly) {
            return $queryBuilder->select('count(l.id)')
                ->getQuery()
                ->getSingleScalarResult();
        }

        // Pagination
        $queryBuilder->setMaxResults($limit)
            ->setFirstResult(($page - 1) * $limit);

        // Exécuter la requête et retourner les résultats
        return $queryBuilder->getQuery()->getResult();
    }



    /**
     * Retourne le nombre total de logs filtrés par les critères de recherche
     */
    // public function countFilteredLogs(
    //     ?string $operationType,
    //     ?string $category,
    //     ?string $author
    // ): int {
    //     $queryBuilder = $this->createQueryBuilder('l')
    //         ->select('COUNT(l.id)');

    //     // Ajout des mêmes filtres
    //     if ($operationType) {
    //         $queryBuilder->andWhere('l.operationType = :operationType')
    //             ->setParameter('operationType', $operationType);
    //     }

    //     if ($category) {
    //         $queryBuilder->andWhere('l.category = :category')
    //             ->setParameter('category', $category);
    //     }

    //     if ($author) {
    //         $queryBuilder->andWhere('l.author = :author')
    //             ->setParameter('author', $author);
    //     }

    //     return (int) $queryBuilder->getQuery()->getSingleScalarResult();
    // }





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
