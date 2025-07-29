<?php

namespace App\Repository\Forms;

use App\Entity\Forms\ValeurChamp;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Psr\Log\LoggerInterface;


/**
 * @extends ServiceEntityRepository<ValeurChamp>
 */
class ValeurChampRepository extends ServiceEntityRepository
{
    private LoggerInterface $logger;
    public function __construct(ManagerRegistry $registry, LoggerInterface $logger)
    {
        parent::__construct($registry, ValeurChamp::class);
        $this->logger = $logger;
    }


    

    public function findAllValeurChamp(): array
    {
        return $this->createQueryBuilder('vf')
            ->select('vf')
            ->where('vf.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteValeurChamp(): int
    {
        return $this->createQueryBuilder('vf')
            ->select('COUNT(vf.id)')
            ->where('vf.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

   



    public function findAllData(Request $request, array $searchFields = []): array
    {

        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date 
        $year = (string) $request->query->get('year');            // Filtrage par annee
        $formulaire = (int) $request->query->get('formulaire');  
        $champFormulaire = (int) $request->query->get('champFormulaire');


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
        $queryBuilder = $this->createQueryBuilder('vf')

            ->select('vf')
            ->leftJoin('vf.formulaire', 'f')
            ->leftJoin('vf.champFormulaire', 'cf')
            ->groupBy('vf.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("vf.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('vf.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('vf.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('vf.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('vf.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('vf.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        if ($formulaire) {
            $queryBuilder->andWhere('f.id = :formulaire')
                ->setParameter('formulaire', $formulaire);
        }
        if ($champFormulaire) {
            $queryBuilder->andWhere('cf.id = :champFormulaire')
                ->setParameter('champFormulaire', $champFormulaire);
        }
        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('vf.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('vf.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('vf.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('vf.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;


        // return $data;
        return [
            'ValeurChamp' => $items,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }

    
    public function findSolicitationsByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('vc')
            ->select('vc, f, cf')
            ->leftJoin('vc.formulaire', 'f')
            ->leftJoin('vc.champFormulaire', 'cf')
            ->where('vc.soumissionnaire = :userId')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = :isDelete')
            ->setParameter('userId', $userId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->orderBy('vc.submissionId', 'ASC')
            ->addOrderBy('vc.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countSolicitationsByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('vc')
            ->select('COUNT(DISTINCT vc.submissionId)')
            ->where('vc.soumissionnaire = :userId')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = :isDelete')
            ->setParameter('userId', $userId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

    

    public function countSolicitationsByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('vc')
            ->select('COUNT(DISTINCT vc.submissionId)')
            ->where('vc.soumissionnaire IN (:userIds)')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getSingleScalarResult();
    }

   

    public function findSolicitationsByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('vc')
            ->select('vc, f, cf')
            ->leftJoin('vc.formulaire', 'f')
            ->leftJoin('vc.champFormulaire', 'cf')
            ->where('vc.soumissionnaire IN (:userIds)')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = :isDelete')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->orderBy('vc.submissionId', 'ASC')
            ->addOrderBy('vc.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countFavorableSolicitationsByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): int
    {
        try {
            // Récupérer les soumissions avec avis non null
            $query = $this->createQueryBuilder('vc')
                ->select('DISTINCT vc.submissionId, vc.avis')
                ->where('vc.soumissionnaire = :userId')
                ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
                ->andWhere('vc.isDelete = :isDelete')
                ->andWhere('vc.avis IS NOT NULL')
                ->setParameter('userId', $userId)
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate)
                ->setParameter('isDelete', false)
                ->getQuery();
    
            $this->logger->debug('Requête SQL (countFavorableSolicitationsByUserAndPeriod)', [
                'sql' => $query->getSQL(),
                'parameters' => $query->getParameters()
            ]);
    
            $results = $query->getResult();
    
            // Compter les soumissions avec au moins un Favorable ou Accord
            $favorableCount = 0;
            $processedSubmissionIds = [];
            foreach ($results as $result) {
                $submissionId = $result['submissionId'];
                if (in_array($submissionId, $processedSubmissionIds)) {
                    continue; // Éviter de compter plusieurs fois la même soumission
                }
    
                $avis = $result['avis'] ?? [];
                if (!is_array($avis)) {
                    try {
                        $avis = json_decode($avis, true) ?: [];
                    } catch (\JsonException $e) {
                        $this->logger->warning('JSON invalide pour avis', [
                            'submissionId' => $submissionId,
                            'avis' => substr((string) $avis, 0, 100),
                            'error' => $e->getMessage()
                        ]);
                        $avis = [];
                    }
                }
    
                foreach ($avis as $entry) {
                    $type = $entry['type'] ?? 'Avis';
                    $avisValue = $entry['avis'] ?? '';
                    if (($type === 'Avis' && $avisValue === 'Favorable') || ($type === 'Decision' && $avisValue === 'Accord')) {
                        $favorableCount++;
                        $processedSubmissionIds[] = $submissionId;
                        break; // Passer à la soumission suivante dès qu'un avis favorable ou accord est trouvé
                    }
                }
            }
    
            $this->logger->info('Résultat countFavorableSolicitationsByUserAndPeriod', [
                'userId' => $userId,
                'startDate' => $startDate->format('Y-m-d'),
                'endDate' => $endDate->format('Y-m-d'),
                'count' => $favorableCount
            ]);
    
            return $favorableCount;
        } catch (\Exception $e) {
            $this->logger->error('Erreur dans countFavorableSolicitationsByUserAndPeriod', [
                'userId' => $userId,
                'error' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return 0;
        }
    }

    public function countFavorableSolicitationsByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
{
    try {
        // Récupérer les soumissions avec avis non null
        $query = $this->createQueryBuilder('vc')
            ->select('DISTINCT vc.submissionId, vc.avis')
            ->where('vc.soumissionnaire IN (:userIds)')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = :isDelete')
            ->andWhere('vc.avis IS NOT NULL')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->setParameter('isDelete', false)
            ->getQuery();

        $this->logger->debug('Requête SQL (countFavorableSolicitationsByDepartmentAndPeriod)', [
            'sql' => $query->getSQL(),
            'parameters' => $query->getParameters()
        ]);

        $results = $query->getResult();

        // Compter les soumissions avec au moins un Favorable ou Accord
        $favorableCount = 0;
        $processedSubmissionIds = [];
        foreach ($results as $result) {
            $submissionId = $result['submissionId'];
            if (in_array($submissionId, $processedSubmissionIds)) {
                continue; // Éviter de compter plusieurs fois la même soumission
            }

            $avis = $result['avis'] ?? [];
            if (!is_array($avis)) {
                try {
                    $avis = json_decode($avis, true) ?: [];
                } catch (\JsonException $e) {
                    $this->logger->warning('JSON invalide pour avis', [
                        'submissionId' => $submissionId,
                        'avis' => substr((string) $avis, 0, 100),
                        'error' => $e->getMessage()
                    ]);
                    $avis = [];
                }
            }

            foreach ($avis as $entry) {
                $type = $entry['type'] ?? 'Avis';
                $avisValue = $entry['avis'] ?? '';
                if (($type === 'Avis' && $avisValue === 'Favorable') || ($type === 'Decision' && $avisValue === 'Accord')) {
                    $favorableCount++;
                    $processedSubmissionIds[] = $submissionId;
                    break; // Passer à la soumission suivante dès qu'un avis favorable ou accord est trouvé
                }
            }
        }

        $this->logger->info('Résultat countFavorableSolicitationsByDepartmentAndPeriod', [
            'userIds' => implode(',', $userIds),
            'startDate' => $startDate->format('Y-m-d'),
            'endDate' => $endDate->format('Y-m-d'),
            'count' => $favorableCount
        ]);

        return $favorableCount;
    } catch (\Exception $e) {
        $this->logger->error('Erreur dans countFavorableSolicitationsByDepartmentAndPeriod', [
            'userIds' => implode(',', $userIds),
            'error' => $e->getMessage(),
            'trace' => substr($e->getTraceAsString(), 0, 1000)
        ]);
        return 0;
    }
}


    
    public function findSolicitationsByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('vc')
            ->select('vc, f, cf')
            ->leftJoin('vc.formulaire', 'f')
            ->leftJoin('vc.champFormulaire', 'cf')
            ->where('f.projet = :project')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->orderBy('vc.submissionId', 'ASC')
            ->addOrderBy('vc.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countSolicitationsByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('vc')
            ->select('COUNT(DISTINCT vc.submissionId)')
            ->leftJoin('vc.formulaire', 'f')
            ->where('f.projet = :project')
            ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
            ->andWhere('vc.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countFavorableSolicitationsByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        try {
            $query = $this->createQueryBuilder('vc')
                ->select('DISTINCT vc.submissionId, vc.avis')
                ->leftJoin('vc.formulaire', 'f')
                ->where('f.projet = :project')
                ->andWhere('vc.createdAt BETWEEN :startDate AND :endDate')
                ->andWhere('vc.isDelete = false')
                ->andWhere('vc.avis IS NOT NULL')
                ->setParameter('project', $projectId)
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate)
                ->getQuery();

            $this->logger->debug('Requête SQL (countFavorableSolicitationsByProjectAndPeriod)', [
                'sql' => $query->getSQL(),
                'parameters' => $query->getParameters()
            ]);

            $results = $query->getResult();

            $favorableCount = 0;
            $processedSubmissionIds = [];
            foreach ($results as $result) {
                $submissionId = $result['submissionId'];
                if (in_array($submissionId, $processedSubmissionIds)) {
                    continue;
                }

                $avis = $result['avis'] ?? [];
                if (!is_array($avis)) {
                    try {
                        $avis = json_decode($avis, true) ?: [];
                    } catch (\JsonException $e) {
                        $this->logger->warning('JSON invalide pour avis', [
                            'submissionId' => $submissionId,
                            'avis' => substr((string) $avis, 0, 100),
                            'error' => $e->getMessage()
                        ]);
                        $avis = [];
                    }
                }

                foreach ($avis as $entry) {
                    $type = $entry['type'] ?? 'Avis';
                    $avisValue = $entry['avis'] ?? '';
                    if (($type === 'Avis' && $avisValue === 'Favorable') || ($type === 'Decision' && $avisValue === 'Accord')) {
                        $favorableCount++;
                        $processedSubmissionIds[] = $submissionId;
                        break;
                    }
                }
            }

            $this->logger->info('Résultat countFavorableSolicitationsByProjectAndPeriod', [
                'projectId' => $projectId,
                'startDate' => $startDate->format('Y-m-d'),
                'endDate' => $endDate->format('Y-m-d'),
                'count' => $favorableCount
            ]);

            return $favorableCount;
        } catch (\Exception $e) {
            $this->logger->error('Erreur dans countFavorableSolicitationsByProjectAndPeriod', [
                'projectId' => $projectId,
                'error' => $e->getMessage(),
                'trace' => substr($e->getTraceAsString(), 0, 1000)
            ]);
            return 0;
        }
    }


    //    /**
    //     * @return ValeurChamp[] Returns an array of ValeurChamp objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('v.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ValeurChamp
    //    {
    //        return $this->createQueryBuilder('v')
    //            ->andWhere('v.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
