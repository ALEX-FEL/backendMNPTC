<?php

namespace App\Repository\Com;

use App\Entity\Com\RendezVous;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<RendezVous>
 */
class RendezVousRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RendezVous::class);
    }

    public function findAllRendezVous(): array
    {
        return $this->createQueryBuilder('rv')
            ->select('rv')
            ->where('rv.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    
    public function countDeleteRendezVous(): int
    {
        return $this->createQueryBuilder('rv')
            ->select('COUNT(rv.id)')
            ->where('rv.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $personnel = (string) $request->query->get('personnel', null);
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
        $queryBuilder = $this->createQueryBuilder('rv')

            ->select('rv')
            ->leftJoin('rv.personnel', 'p') // Inclut tous les projet
            ->groupBy('rv.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("rv.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('rv.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('rv.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('rv.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('rv.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }



        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('rv.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('rv.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('rv.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($personnel) {
            $queryBuilder->andWhere('p.id = :personnel')
                ->setParameter('personnel', $personnel);
        }


        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('rv.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('rv.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'RendezVous' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }

   
    public function countAppointmentsByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.personnel = :userId')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->setParameter('userId', $userId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countSuccessfulAppointmentsByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.personnel = :userId')
            ->andWhere('r.statut = :statut')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->setParameter('userId', $userId)
            ->setParameter('statut', 'Oui')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getTotalMontantDepenseByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.montantDepense), 0)')
            ->where('r.personnel = :userId')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->setParameter('userId', $userId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRendezVousByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('rv')
            ->select('rv')
            ->where('rv.personnel = :userId')
            ->andWhere('rv.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('rv.isDelete = :isDelete')
            ->setParameter('userId', $userId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();
    }

    public function countAppointmentsByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.personnel IN (:userIds)')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countSuccessfulAppointmentsByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.personnel IN (:userIds)')
            ->andWhere('r.statut = :statut')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('statut', 'Oui')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getTotalMontantDepenseByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.montantDepense), 0)')
            ->where('r.personnel IN (:userIds)')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRendezVousByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('r')
            ->select('r')
            ->where('r.personnel IN (:userIds)')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();
    }



    
    public function countAppointmentsByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.projet = :project')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countSuccessfulAppointmentsByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.projet = :project')
            ->andWhere('r.statut = :statut')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('statut', 'Oui')
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getTotalMontantDepenseByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.montantDepense), 0)')
            ->where('r.projet = :project')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRendezVousByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('r')
            ->select('r')
            ->where('r.projet = :project')
            ->andWhere('r.dateDebut BETWEEN :startDate AND :endDate')
            ->andWhere('r.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    //    /**
    //     * @return RendezVous[] Returns an array of RendezVous objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?RendezVous
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
