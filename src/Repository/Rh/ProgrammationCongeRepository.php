<?php

namespace App\Repository\Rh;

use App\Entity\Rh\ProgrammationConge;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<ProgrammationConge>
 */
class ProgrammationCongeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ProgrammationConge::class);
    }
    public function getNbreJoursByPersonnelAndYear(int $personnelId, int $year): ?int
    {
        $startYear = new \DateTime("$year-01-01 00:00:00");
        $endYear = new \DateTime("$year-12-31 23:59:59");

        $result = $this->createQueryBuilder('pc')
            ->select('pc.nbreJours')
            ->andWhere('pc.personnel = :personnel')
            ->andWhere('pc.dateDebut BETWEEN :startYear AND :endYear')
            ->andWhere('pc.isDelete = false')
            ->setParameter('personnel', $personnelId)
            ->setParameter('startYear', $startYear)
            ->setParameter('endYear', $endYear)
            ->getQuery()
            ->getOneOrNullResult();

        if ($result && isset($result['nbreJours'])) {
            return (int) $result['nbreJours'];
        }

        return null; // ou 0 si tu préfères retourner zéro quand pas de résultat
    }


        public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $personnel = (int) $request->query->get('personnel', null);
        $year = (int) $request->query->get('year', date('Y'));
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'ASC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression

        // Si "limit" est égal à 0, désactive la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }

        $queryBuilder = $this->createQueryBuilder('p')

            ->select('p')
            ->leftJoin('p.personnel', 'u') // Jointure avec la table des utilisateurs
            ->groupBy('p.id') // Regrouper par NumCpt (car c'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("p.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        if ($personnel) {
            $queryBuilder->andWhere('u.id = :personnel')
                ->setParameter('personnel', $personnel);
        }
        
        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('p.dateDebut BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('p.id', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
            ->orderBy('p.id', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'ProgrammationConge' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }

    //    /**
    //     * @return ProgrammationConge[] Returns an array of ProgrammationConge objects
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

    //    public function findOneBySomeField($value): ?ProgrammationConge
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
