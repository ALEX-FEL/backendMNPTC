<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Programme;
use App\Exception\InvalidArgumentException;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Programme>
 */
class ProgrammeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Programme::class);
    }


    public function findAllProgramme(): array
    {
        return $this->createQueryBuilder('pg')
            ->select('pg')
            ->where('pg.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }
    public function findAllProgrammebyYear(): array
    {
        $year = (int) date('Y');
        return $this->createQueryBuilder('pg')
            ->select('pg')
            ->where('pg.isDelete = :isDelete')
            ->andWhere('pg.anneeFiscale = :anneeFiscale')
            ->setParameter('anneeFiscale', $year)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    public function countDeleteProgramme(): int
    {
        return $this->createQueryBuilder('pg')
            ->select('COUNT(pg.id)')
            ->where('pg.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllProgrammeWithNumberOfProjet(): array
    {

        // Création du QueryBuilder
        $queryBuilder = $this->createQueryBuilder('pg')
            ->select('pg', 'COALESCE(SUM(CASE WHEN p.isDelete = :projet_is_delete THEN 1 ELSE 0 END), 0) as nbrProjet')

            ->leftJoin('pg.projets', 'p') // Inclut tous les comptes
            ->where('pg.isDelete = :is_delete')
            ->setParameter('is_delete', false)
            ->setParameter('projet_is_delete', false) // Filtre sur les projet non supprimés
            ->groupBy('pg.id');

        return $queryBuilder->getQuery()->getResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression

        $year = (string) $request->query->get('year', date('Y'));            // Filtrage par date de fin


        // Si "limit" est égal à 0, désactive la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }

        $queryBuilder = $this->createQueryBuilder('pg')

            ->select('pg', 'COALESCE(SUM(CASE WHEN p.isDelete = :projet_is_delete THEN 1 ELSE 0 END), 0) as nbrProjets')
            ->leftJoin('pg.projets', 'p') // Inclut tous les comptesp
            ->setParameter('projet_is_delete', false) // Filtre sur les utilisateurs non supprimés
            ->groupBy('pg.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("pg.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }


        if ($year) {

            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('pg.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('pg.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('pg.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('pg.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Programme' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }









    
    public function findProgrammesForDashboard(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $qb = $this->createQueryBuilder('pg')
            ->select([
                'pg.id',
                'pg.nomProgramme',
                's.lastName AS superviseur',
                'pg.createdAt',
                'pg.budget',
            ])
            ->leftJoin('pg.superviseur', 's')
            ->where('pg.isDelete = false');

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        return $qb->getQuery()->getArrayResult();
    }
    

    //    /**
//     * @return Programme[] Returns an array of Programme objects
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

    //    public function findOneBySomeField($value): ?Programme
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
