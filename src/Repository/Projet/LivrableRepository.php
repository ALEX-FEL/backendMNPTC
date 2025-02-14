<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Livrable;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Livrable>
 */
class LivrableRepository extends ServiceEntityRepository
{
    private TacheRepository $tacheRepository;
    public function __construct(ManagerRegistry $registry, TacheRepository $tacheRepository)
    {
        parent::__construct($registry, Livrable::class);
        $this->tacheRepository = $tacheRepository;
    }


    public function findAllLivrable(): array
    {
        return $this->createQueryBuilder('l')
            ->select('l')
            ->where('l.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function findProjet($id): int
    {
        $lastID = $this->createQueryBuilder('l')
            ->select('p.id')
            ->leftJoin('l.projet', 'p') // Inclut tous les comptesp
            ->where('l.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();

        return $lastID !== null ? (int) $lastID : 0; // Retourne 0 si la valeur est null
    }

    public function countDeleteLivrable(): int
    {
        return $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->where('l.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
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
        $queryBuilder = $this->createQueryBuilder('l')

            ->select('l')
            ->leftJoin('l.projet', 'p') // Inclut tous les comptesp
            ->leftJoin('p.Programme', 'pg') // Inclut tous les comptesp
            ->groupBy('l.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("l.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('l.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('l.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('l.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('l.createdAt <= :date2');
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
            $queryBuilder->andWhere('l.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('l.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($projet) {
            $queryBuilder->andWhere('p.id = :projet')
                ->setParameter('projet', $projet);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('l.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('l.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Livrable' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }






    public function findAllLivrablebyProjet(Request $request, array $searchFields = []): array
    {
        $projet = (int) $request->query->get('projet', null);

        $queryBuilder = $this->createQueryBuilder('l')
            ->select('l', 't')
            ->leftJoin('l.taches', 't') // Associe les tâches aux livrables
            ->andWhere('l.isDelete = :isDelete')
            ->andWhere('l.projet = :projet')
            ->setParameter('projet', $projet)
            ->setParameter('isDelete', false)
            ->orderBy('l.id', 'ASC') // Tri par ID (optionnel)
        ;

        $items = $queryBuilder
            ->getQuery()
            ->getResult();

        return [
            $items,
        ];
    }





















    //    /**
    //     * @return Livrable[] Returns an array of Livrable objects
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

    //    public function findOneBySomeField($value): ?Livrable
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
