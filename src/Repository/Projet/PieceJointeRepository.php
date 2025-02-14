<?php

namespace App\Repository\Projet;

use App\Entity\Projet\PieceJointe;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<PieceJointe>
 */
class PieceJointeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, PieceJointe::class);
    }












    public function findAllPieceJointe(): array
    {
        return $this->createQueryBuilder('pj')
            ->select('pj')
            ->where('pj.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeletePieceJointe(): int
    {
        return $this->createQueryBuilder('pj')
            ->select('COUNT(pj.id)')
            ->where('pj.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $tache = (int) $request->query->get('tache', null);
        $projet = (int) $request->query->get('projet', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date           // Filtrage par date de fin


        // Si "limit" est égal à 0, désactive la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }

        // Vérification des formats des dates
        if ($startDate && !$this->isValidDateFormat($startDate)) {
            throw new InvalidArgumentException();
        }
        if ($endDate && !$this->isValidDateFormat($endDate)) {
            throw new InvalidArgumentException();
        }
        if ($date && !$this->isValidDateFormat($date)) {
            throw new InvalidArgumentException();
        }
        $queryBuilder = $this->createQueryBuilder('pj')

            ->select('pj')
            ->leftJoin('pj.tache', 't') // Inclut tous les projet
            ->leftJoin('t.projet', 'p') // Inclut tous les projet
            ->leftJoin('p.Programme', 'pg') // Inclut tous les programme
            ->groupBy('pj.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("pj.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('pj.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('pj.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('pj.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('pj.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {

            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('pj.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('pj.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($projet) {
            $queryBuilder->andWhere('p.id = :projet')
                ->setParameter('projet', $projet);
        }

        if ($tache) {
            $queryBuilder->andWhere('t.id = :tache')
                ->setParameter('tache', $tache);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('pj.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('pj.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'piece_jointe' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }













    // public function findAllPieceJointe(): array
    // {
    //     return $this->createQueryBuilder('pj')
    //         ->select('pj')
    //         ->where('pj.isDelete = :isDelete')
    //         ->setParameter('isDelete', false)
    //         ->getQuery()
    //         ->getResult(); // Retourne un tableau d'utilisateurs
    // }


    // public function countDeletePieceJointe(): int
    // {
    //     return $this->createQueryBuilder('t')
    //         ->select('COUNT(t.id)')
    //         ->where('t.isDelete = :is_delete')
    //         ->setParameter('is_delete', 1)
    //         ->getQuery()
    //         ->getSingleScalarResult();
    // }


    // public function findAllData(Request $request, array $searchFields = []): array
    // {
    //     // Récupère les paramètres de pagination et de filtrage depuis la requête
    //     $projet = (int) $request->query->get('projet', null);
    //     $livrable = (int) $request->query->get('livrable', null);
    //     $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
    //     $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
    //     $search = (string) $request->query->get('search');           // Recherche par mot-clé
    //     $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
    //     $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
    //     $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
    //     $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
    //     $year = (string) $request->query->get('year');            // Filtrage par date de fin
    //     $date = (string) $request->query->get('date');            // Filtrage par date           // Filtrage par date de fin


    //     // Si "limit" est égal à 0, désactive la pagination
    //     if ($limit === 0) {
    //         $limit = null; // Pas de limite
    //     }

    //     // Vérification des formats des dates
    //     if ($startDate && !$this->isValidDateFormat($startDate)) {
    //         throw new InvalidArgumentException();
    //     }
    //     if ($endDate && !$this->isValidDateFormat($endDate)) {
    //         throw new InvalidArgumentException();
    //     }
    //     if ($date && !$this->isValidDateFormat($date)) {
    //         throw new InvalidArgumentException();
    //     }
    //     $queryBuilder = $this->createQueryBuilder('t')

    //         ->select('t')
    //         ->leftJoin('t.projet', 'p') // Inclut tous les projet
    //         ->leftJoin('t.livrable', 'l') // Inclut tous les projet
    //         ->leftJoin('p.Programme', 'pg') // Inclut tous les programme
    //         ->groupBy('t.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
    //     ;

    //     // Recherche par mot-clé sur les champs spécifiés
    //     if ($search && $searchFields) {
    //         foreach ($searchFields as $field) {
    //             $queryBuilder->orWhere("t.$field LIKE :search");
    //         }
    //         $queryBuilder->setParameter('search', "%$search%");
    //     }

    //     // Filtrage par date de début (start_date)
    //     if ($startDate) {
    //         $queryBuilder->andWhere('t.createdAt >= :startDate');
    //         $queryBuilder->setParameter('startDate', new \DateTime($startDate));
    //     }

    //     // Filtrage par date de fin (end_date)
    //     if ($endDate) {
    //         $queryBuilder->andWhere('t.createdAt <= :endDate');
    //         $queryBuilder->setParameter('endDate', new \DateTime($endDate));
    //     }

    //     // Filtrage par date (date)
    //     if ($date) {
    //         $date1 = $date . ' 00:00:01';
    //         $queryBuilder->andWhere('t.createdAt >= :date1');
    //         $queryBuilder->setParameter('date1', new \DateTime($date1));
    //         $date2 = $date . ' 23:59:59';
    //         $queryBuilder->andWhere('t.createdAt <= :date2');
    //         $queryBuilder->setParameter('date2', new \DateTime($date2));
    //     }


    //     if ($year) {

    //         $queryBuilder
    //             ->andWhere('pg.anneeFiscale = :anneeFiscale')
    //             ->setParameter('anneeFiscale', $year)
    //         ;
    //     }

    //     // Filtrage par isDelete
    //     if ($isDelete == 'false') {
    //         $queryBuilder->andWhere('t.isDelete = :isDelete')
    //             ->setParameter('isDelete', false);
    //     } elseif ($isDelete == 'true') {
    //         $queryBuilder->andWhere('t.isDelete = :isDelete')
    //             ->setParameter('isDelete', true);
    //     }

    //     if ($projet) {
    //         $queryBuilder->andWhere('p.id = :projet')
    //             ->setParameter('projet', $projet);
    //     }

    //     if ($livrable) {
    //         $queryBuilder->andWhere('l.id = :livrable')
    //             ->setParameter('livrable', $livrable);
    //     }

    //     $totalItems = count($queryBuilder->getQuery()->getResult());



    //     // Gestion de la pagination
    //     if ($limit !== null) {
    //         // Récupération des éléments paginés
    //         $items = $queryBuilder
    //             ->setFirstResult(($page - 1) * $limit)  // Index de départ
    //             ->setMaxResults($limit)                 // Nombre maximum d'éléments
    //             ->orderBy('t.createdAt', $orderBy)      // Tri par date de création
    //             ->getQuery()
    //             ->getResult()
    //         ;
    //     } else {
    //         // Récupération sans pagination (tous les éléments)
    //         $items = $queryBuilder
    //             ->orderBy('t.createdAt', $orderBy)
    //             ->getQuery()
    //             ->getResult()
    //         ;
    //     }

    //     // Calcul du nombre total de pages (si la pagination est activée)
    //     $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

    //     // return $data;
    //     return [
    //         'PieceJointe' => $items,              // Les entités récupérées
    //         'total_items' => $totalItems,   // Les entités récupérées
    //         'current_page' => $page,        // Page actuelle
    //         'total_pages' => $totalPages,   // Nombre total de pages
    //     ];
    // }






















    //    /**
    //     * @return PieceJointe[] Returns an array of PieceJointe objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?PieceJointe
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
