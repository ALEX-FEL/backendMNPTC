<?php

namespace App\Repository\Projet;

use App\Entity\Core\Departement;
use App\Entity\Core\Role;
use App\Entity\Core\User;
use App\Entity\Core\UserRole;
use App\Entity\Projet\Tache;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Tache>
 */
class TacheRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;
    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Tache::class);
        $this->entityManager = $entityManager;
    }

    
    /**
     * Trouver les tâches passées en fonction de la date limite.
     * 
     * @param \DateTime $dateLimite
     * @return Tache[] Retourne les tâches passées
     */
    public function findTachesPassees(\DateTime $dateLimite, string $periodicite): array
    {
        return $this->createQueryBuilder('t')
            ->join('t.listeTache', 'lt')
            ->where('t.dateFin < :dateLimite')
            ->andWhere('t.isDelete = 0')
            ->andWhere('t.isArchive = 0') // Only non-archived tasks
            ->andWhere('lt.periodicite = :periodicite')
            ->setParameter('dateLimite', $dateLimite)
            ->setParameter('periodicite', $periodicite)
            ->orderBy('t.dateFin', 'ASC')
            ->getQuery()
            ->getResult();
    }


 // Dans TacheRepository.php
//  public function findActiveTacheForPeriod($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin): ?Tache
//  {
//      return $this->createQueryBuilder('t')
//          ->where('t.livrable = :livrable')
//          ->andWhere('t.listeTache = :listeTache')
//          ->andWhere('t.isDelete = :isDelete')
//          ->andWhere('t.isArchive = :isArchive')
//          ->andWhere('t.dateDebut BETWEEN :start AND :end')
//          ->setParameter('livrable', $livrable)
//          ->setParameter('listeTache', $listeTache)
//          ->setParameter('isDelete', false)
//          ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
//          ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'))
//          ->setMaxResults(1)
//          ->getQuery()
//          ->getOneOrNullResult();
//  }

public function findDeletedTacheForPeriod($livrable, $listeTache, $dateDebut, $dateFin)
{
    return $this->createQueryBuilder('t')
        ->where('t.livrable = :livrable')
        ->andWhere('t.listeTache = :listeTache')
        ->andWhere('t.isDelete = true')
        ->andWhere('t.dateDebut BETWEEN :start AND :end')
        ->setParameter('livrable', $livrable)
        ->setParameter('listeTache', $listeTache)
        ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
        ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'))
        ->setMaxResults(1)
        ->getQuery()
        ->getOneOrNullResult();
}


    public function findtacheByProjet($projet): array
    {
        $lastID = $this->createQueryBuilder('t')
            ->select('t.id', 'l.nomLivrable', 't.nomTache', 't.dateDebut', 't.dateFin', 't.statut')
            ->leftJoin('t.projet', 'p') 
            ->leftJoin('t.livrable', 'l')// Inclut tous les comptesp
            ->where('p.id = :projet')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->setParameter('projet', $projet)
            ->getQuery()
            ->getResult();

        return $lastID; // Retourne 0 si la valeur est null
    }


    public function findProjet($id): int
    {
        $lastID = $this->createQueryBuilder('t')
            ->select('p.id')
            ->leftJoin('t.projet', 'p') // Inclut tous les comptesp
            ->where('t.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getSingleScalarResult();

        return $lastID !== null ? (int) $lastID : 0; // Retourne 0 si la valeur est null
    }


    public function findAllTache(): array
    {
        return $this->createQueryBuilder('t')
            ->select('t')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->setMaxResults(5)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countTachesParStatuts(int $projetId): array
    {
        $qb = $this->createQueryBuilder('t')
            ->select("
                SUM(CASE WHEN t.statut = 'Pas Commencé' AND t.isDelete = false THEN 1 ELSE 0 END) AS pas_commencer,
                SUM(CASE WHEN t.statut = 'En cours' AND t.isDelete = false THEN 1 ELSE 0 END) AS en_cour,
                SUM(CASE WHEN t.statut = 'Fait' AND t.isDelete = false THEN 1 ELSE 0 END) AS fait,
                SUM(CASE WHEN t.statut = 'Terminé' AND t.isDelete = false THEN 1 ELSE 0 END) AS terminer,
                SUM(CASE WHEN t.isArchive = true AND t.isDelete = false THEN 1 ELSE 0 END) AS archiver
            ")
            ->leftJoin('t.projet', 'p')
            ->where('p.id = :projetId')
            ->andWhere('t.isDelete = false')
            ->setParameter('projetId', $projetId);

        return $qb->getQuery()->getSingleResult(); // Renvoie un tableau associatif avec chaque valeur
    }



    public function countDeleteTache(): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findArchive(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $projet = (int) $request->query->get('projet', null);
        $livrable = (int) $request->query->get('livrable', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page   
        $year = (string) $request->query->get('year', date('Y'));     // Filtrage par l'année


        // Si "limit" est égal à 0, désactive la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }

        $queryBuilder = $this->createQueryBuilder('t')

            ->select('t.id', 'p.name', 't.nomTache', 'l.nomLivrable', 't.justificatifAchevement')
            ->leftJoin('t.projet', 'p') // Inclut tous les projet
            ->leftJoin('t.livrable', 'l') // Inclut tous les projet
            ->leftJoin('p.Programme', 'pg') // Inclut tous les programme
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('p.isDelete = :isDelete')
            ->andWhere('l.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->groupBy('t.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
            ->orderBy('t.id', 'Desc');
        ;


        if ($year) {

            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year)
            ;
        }


        if ($projet) {
            $queryBuilder->andWhere('p.id = :projet')
                ->setParameter('projet', $projet);
        }

        if ($livrable) {
            $queryBuilder->andWhere('l.id = :livrable')
                ->setParameter('livrable', $livrable);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Tache' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }

    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $projet = (int) $request->query->get('projet', null);
        $livrable = (int) $request->query->get('livrable', null);
        $responsable = (int) $request->query->get('responsable', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $isArchive = $request->query->get('isArchive', 'false'); // Filtrage par archive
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
        $queryBuilder = $this->createQueryBuilder('t')

            ->select('t')
            ->leftJoin('t.projet', 'p') // Inclut tous les projet
            ->leftJoin('t.livrable', 'l') // Inclut tous les projet
            ->leftJoin('t.responsable', 'u') // Inclut tous les projet
            ->leftJoin('p.Programme', 'pg') // Inclut tous les programme
            ->groupBy('t.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("t.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('t.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('t.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('t.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('t.createdAt <= :date2');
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
            $queryBuilder->andWhere('t.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('t.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        // Filtrage par isArchive
        if ($isArchive == 'false') {
            $queryBuilder->andWhere('t.isArchive = :isArchive')
                ->setParameter('isArchive', false);
        } elseif ($isArchive == 'true') {
            $queryBuilder->andWhere('t.isArchive = :isArchive')
                ->setParameter('isArchive', true);
        }

        if ($projet) {
            $queryBuilder->andWhere('p.id = :projet')
                ->setParameter('projet', $projet);
        }

        if ($responsable) {
            $queryBuilder->andWhere('u.id = :responsable')
                ->setParameter('responsable', $responsable);
        }

        if ($livrable) {
            $queryBuilder->andWhere('l.id = :livrable')
                ->setParameter('livrable', $livrable);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('t.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('t.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Tache' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }



    /**
     * Find up to 5 unarchived, undeleted tasks for dashboard for a specific user.
     *
     * @param int $user
     * @return Tache[]
     */
    public function findAllTachefordashboard(int $user): array
{
    $limit = 10;

    $queryBuilder = $this->createQueryBuilder('t')
        ->select('t.nomTache', 't.dateFin', 't.dateDebut', 'p.name AS projet')
        ->innerJoin('t.responsable', 'u')
        ->innerJoin('t.projet', 'p')
        ->andWhere('t.isDelete = false')
        ->andWhere('t.isArchive = false')
        // ->andWhere('t.nomTache <> :defaultTask')
        ->andWhere('u.id = :responsable')
        ->andWhere('t.statut NOT IN (:statutsExclus)')
        ->setParameter('responsable', $user)
        // ->setParameter('defaultTask', 'Nouvelle Tâche')
        ->setParameter('statutsExclus', ['Terminé', 'Fait'])
        ->orderBy('t.dateDebut', 'ASC')
        ->addOrderBy('t.id', 'ASC')
        ->setMaxResults($limit);

    return $queryBuilder->getQuery()->getArrayResult();
}




    public function findAllTachebyUser(Request $request): array
    {
        $responsable = (int) $request->query->get('responsable', null);
        $today = (new \DateTime())->format('Y-m-d'); // Date du jour sans l'heure
        $startOfWeek = (new \DateTime('Monday this week'))->format('Y-m-d');
        $endOfWeek = (new \DateTime('Sunday this week'))->format('Y-m-d');

        $queryBuilder = $this->createQueryBuilder('t')
            ->select('t', 'a', 'd', 'c', 'p')
            ->leftJoin('t.responsable', 'u')
            ->leftJoin('t.actualites', 'a')
            ->leftJoin('t.difficulteRencontres', 'd')
            ->leftJoin('t.commentaires', 'c')
            ->leftJoin('t.pieceJointes', 'p')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('u.id = :responsable')
            ->setParameter('responsable', $responsable)
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->orderBy('t.dateDebut', 'ASC');

        $taches = $queryBuilder->getQuery()->getResult();

        $groupedTasks = [
            'Taches_Passees' => [],
            'AujourdHui' => [],
            'Cette_Semaine' => [],
            'Plus_Tard' => [],
            'Sans_Date' => []
        ];

        foreach ($taches as $tache) {
            /** @var Tache $tache */
            $dateDebut = $tache->getDateDebut()?->format('Y-m-d'); // Convertir la date en Y-m-d
            $dateFin = $tache->getDateFin()?->format('Y-m-d'); // Convertir la date en Y-m-d
            $statut = $tache->getStatut();

            if ($dateFin !== null) {
                if ($dateFin < $today && $statut !== "Fait" && $statut !== "Terminé") {
                    $groupedTasks['Taches_Passees'][] = $tache;
                } elseif ($dateFin === $today) {
                    $groupedTasks['AujourdHui'][] = $tache;
                } elseif ($dateFin >= $startOfWeek && $dateFin <= $endOfWeek) {
                    $groupedTasks['Cette_Semaine'][] = $tache;
                } elseif ($dateFin > $endOfWeek) {
                    $groupedTasks['Plus_Tard'][] = $tache;
                }
            } else {
                $groupedTasks['Sans_Date'][] = $tache;
            }
        }

        return $groupedTasks;
    }


    public function findAllTacheByDepartementOrUser(Request $request, EntityManagerInterface $em): array
    {
        $userId = (int) $request->query->get('responsable', null);
        $today = (new \DateTime())->format('Y-m-d');
        $startOfWeek = (new \DateTime('Monday this week'))->format('Y-m-d');
        $endOfWeek = (new \DateTime('Sunday this week'))->format('Y-m-d');
    
        $user = $em->getRepository(User::class)->find($userId);
        $userRoles = $em->getRepository(UserRole::class)->findBy(['user' => $user]);
    
        $userIds = [$userId]; // Initialisation
    
        $roleRepo = $em->getRepository(Role::class);
        $userRoleRepo = $em->getRepository(UserRole::class);
    
        // 🔁 Fonction récursive : récupérer tous les rôles enfants (N-1, N-2, ...)
        $getSubordinateRolesRecursively = function ($role) use (&$getSubordinateRolesRecursively, $roleRepo) {
            $subRoles = $roleRepo->findBy(['posteSup' => $role]);
            $all = [];
    
            foreach ($subRoles as $subRole) {
                $all[] = $subRole;
                $all = array_merge($all, $getSubordinateRolesRecursively($subRole));
            }
    
            return $all;
        };
    
        foreach ($userRoles as $userRole) {
            $role = $userRole->getRole();
            if ($role) {
                $subRoles = $getSubordinateRolesRecursively($role);
                foreach ($subRoles as $subRole) {
                    $subUserRoles = $userRoleRepo->findBy(['role' => $subRole]);
                    foreach ($subUserRoles as $subUserRole) {
                        $userIds[] = $subUserRole->getUser()->getId();
                    }
                }
            }
        }
    
        $userIds = array_unique($userIds);
    
        // 💼 Requête des tâches comme avant
        $queryBuilder = $this->createQueryBuilder('t')
            ->select('t', 'a', 'd', 'c', 'p')
            ->leftJoin('t.responsable', 'u')
            ->leftJoin('t.actualites', 'a')
            ->leftJoin('t.difficulteRencontres', 'd')
            ->leftJoin('t.commentaires', 'c')
            ->leftJoin('t.pieceJointes', 'p')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('u.id IN (:userIds)')
            ->setParameter('userIds', $userIds)
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->orderBy('t.dateDebut', 'ASC');
    
        $taches = $queryBuilder->getQuery()->getResult();
    
        // ⏳ Groupement comme avant
        $groupedTasks = [
            'Taches_Passees' => [],
            'AujourdHui' => [],
            'Cette_Semaine' => [],
            'Plus_Tard' => [],
            'Sans_Date' => []
        ];
    
        foreach ($taches as $tache) {
            $dateFin = $tache->getDateFin()?->format('Y-m-d');
            $statut = $tache->getStatut();
    
            if ($dateFin !== null) {
                if ($dateFin < $today && $statut !== "Fait" && $statut !== "Terminé") {
                    $groupedTasks['Taches_Passees'][] = $tache;
                } elseif ($dateFin === $today) {
                    $groupedTasks['AujourdHui'][] = $tache;
                } elseif ($dateFin >= $startOfWeek && $dateFin <= $endOfWeek) {
                    $groupedTasks['Cette_Semaine'][] = $tache;
                } elseif ($dateFin > $endOfWeek) {
                    $groupedTasks['Plus_Tard'][] = $tache;
                }
            } else {
                $groupedTasks['Sans_Date'][] = $tache;
            }
        }
    
        return $groupedTasks;
    }
    

    public function suiviResponsables(
        array $responsableIds,
        string $startDate,
        string $endDate
    ): array {
        if (empty($responsableIds)) {
            return ['execution' => [], 'perspective' => []];
        }
    
        // 📅 Définir les plages de dates
        $start = (new \DateTime($startDate . ' 00:00:00'))->format('Y-m-d H:i:s');
        $end = (new \DateTime($endDate . ' 23:59:59'))->format('Y-m-d H:i:s');
    
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.livrable', 'l')
            ->leftJoin('t.responsable', 'r')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.isDelete = false')
            ->setParameter('userIds', $responsableIds);
    
        // 🟢 Tâches exécutées dans la période
        $tachesExecution = clone $qb;
        $tachesExecution->andWhere('t.dateFin BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end);
        $resultsExecution = $tachesExecution->getQuery()->getResult();
    
        // 🔁 Anciennes tâches non terminées
        $tachesAvant = clone $qb;
        $tachesAvant->andWhere('t.dateFin < :start')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->andWhere('t.isArchive = false')
            ->setParameter('start', $start)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);
        $resultsAnterieures = $tachesAvant->getQuery()->getResult();
    
        $executionResults = $this->formatTaches2(array_merge($resultsExecution, $resultsAnterieures));
    
        // 🔮 Perspective (semaine suivante)
        $startNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+1 day')->format('Y-m-d H:i:s');
        $endNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+7 days')->format('Y-m-d 23:59:59');
    
        $tachesNext = clone $qb;
        $tachesNext
            ->andWhere('t.dateFin BETWEEN :startNext AND :endNext')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('startNext', $startNext)
            ->setParameter('endNext', $endNext)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);
    
        $perspectiveResults = $this->formatTaches($tachesNext->getQuery()->getResult(), false);
    
        return [
            'execution' => $executionResults,
            'perspective' => $perspectiveResults
        ];
    }
    



    public function suiviDepartement(
        int $departementId,
        string $startDate,
        string $endDate,
        EntityManagerInterface $em
    ): array {
        $roles = $em->getRepository(Role::class)->findBy(['IdDepartement' => $departementId]);
    
        $userIds = [];
        foreach ($roles as $role) {
            $userRoles = $em->getRepository(UserRole::class)->findBy(['role' => $role]);
            foreach ($userRoles as $userRole) {
                $userIds[] = $userRole->getUser()->getId();
            }
        }
    
        $userIds = array_unique($userIds);
        if (empty($userIds)) {
            return ['execution' => [], 'perspective' => []];
        }
    
        // 📅 Définir les plages de dates
        $start = (new \DateTime($startDate . ' 00:00:00'))->format('Y-m-d H:i:s');
        $end = (new \DateTime($endDate . ' 23:59:59'))->format('Y-m-d H:i:s');
    
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.livrable', 'l')
            ->leftJoin('t.responsable', 'r')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.isDelete = false')
            ->setParameter('userIds', $userIds);
    
        // 🟢 Tâches exécutées dans la période
        $tachesExecution = clone $qb;
        $tachesExecution->andWhere('t.dateFin BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end);
        $resultsExecution = $tachesExecution->getQuery()->getResult();
    
        // 🔁 Ajouter les anciennes tâches non Terminés
        $tachesAvant = clone $qb;
        $tachesAvant->andWhere('t.dateFin < :start')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->andWhere('t.isArchive = false')
            ->setParameter('start', $start)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);
        $resultsAnterieures = $tachesAvant->getQuery()->getResult();
    
        $executionResults = $this->formatTaches2(array_merge($resultsExecution, $resultsAnterieures));
    
        // 🔮 Perspective (semaine suivante)
        $startNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+1 day')->format('Y-m-d H:i:s');
        $endNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+7 days')->format('Y-m-d 23:59:59');
    
        $tachesNext = clone $qb;
        $tachesNext
            ->andWhere('t.dateFin BETWEEN :startNext AND :endNext')
            ->andWhere('t.isArchive = false')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('startNext', $startNext)
            ->setParameter('endNext', $endNext)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);
    
        $perspectiveResults = $this->formatTaches($tachesNext->getQuery()->getResult(), false);
    
        return [
            'execution' => $executionResults,
            'perspective' => $perspectiveResults
        ];
    }
    
    private function formatTaches2(array $taches, bool $groupByStatus = true): array
{
    $result = [];

    foreach ($taches as $tache) {
        $isArchived = $tache->getIsArchive();
        $statut = $tache->getStatut();
        $projet = $tache->getProjet()?->getName() ?? 'Sans projet';
        $livrable = $tache->getLivrable()?->getNomLivrable() ?? 'Sans livrable';

        // Statut affiché
        $statutAffiche = $isArchived
            ? (in_array($statut, ['Archive', 'Archivée']) ? 'Terminé' : $statut)
            : $statut;

        $entry = [
            'tache' => $tache->getNomTache(),
            'date_debut' => $tache->getDateDebut()?->format('Y-m-d'),
            'date_fin' => $tache->getDateFin()?->format('Y-m-d'),
            'responsable' => $tache->getResponsable()?->getLastName(),
            'statut' => $statutAffiche
        ];

        // Initialisation du projet et livrable dans le résultat
        if (!isset($result[$projet])) {
            $result[$projet] = [];
        }
        if (!isset($result[$projet][$livrable])) {
            $result[$projet][$livrable] = $groupByStatus ? ['terminees' => [], 'non_terminees' => []] : [];
        }

        // Ajout de la tâche
        if ($groupByStatus) {
            if ($isArchived && in_array($statut, ['Fait', 'Terminé', 'Archive', 'Archivée'])) {
                $result[$projet][$livrable]['terminees'][] = $entry;
            } elseif (in_array($statut, ['Fait', 'Terminé'])) {
                $result[$projet][$livrable]['terminees'][] = $entry;
            } else {
                $result[$projet][$livrable]['non_terminees'][] = $entry;
            }
        } else {
            $result[$projet][$livrable][] = $entry;
        }
    }

    return $result;
}

    

private function formatTaches(array $taches, bool $groupByStatus = true): array
{
    $result = $groupByStatus ? ['terminees' => [], 'non_terminees' => []] : [];

    foreach ($taches as $tache) {
        $isArchived = $tache->getIsArchive(); // ou getIsArchive(), selon ton entité

        // Statut affiché (force à "Archivée" si archive)
        $statutAffiche = $isArchived ? 'Archivée' : $tache->getStatut();

        $entry = [
            'projet' => $tache->getProjet()?->getName(),
            'tache' => $tache->getNomTache(),
            'livrable' => $tache->getLivrable()?->getNomLivrable(),
            'date_debut' => $tache->getDateDebut()?->format('Y-m-d'),
            'date_fin' => $tache->getDateFin()?->format('Y-m-d'),
            'responsable' => $tache->getResponsable()?->getLastName(),
            'statut' => $statutAffiche
        ];

        if ($groupByStatus) {
            if ($isArchived || in_array($tache->getStatut(), ['Fait', 'Terminé'])) {
                $result['terminees'][] = $entry;
            } else {
                $result['non_terminees'][] = $entry;
            }
        } else {
            $result[] = $entry;
        }
    }

    return $result;
}




public function suiviProjet(
    int $projetId,
    ?string $startDate,
    ?string $endDate,
    EntityManagerInterface $em
): array {
    $qb = $this->createQueryBuilder('t')
        ->leftJoin('t.projet', 'p')
        ->leftJoin('t.livrable', 'l')
        ->leftJoin('t.responsable', 'r')
        ->where('p.id = :projetId')
        ->andWhere('t.isArchive = false')
        ->andWhere('t.isDelete = false')
        ->setParameter('projetId', $projetId);

    $executionResults = [];
    $perspectiveResults = [];

    if ($startDate && $endDate) {
        $start = (new \DateTime($startDate . ' 00:00:00'))->format('Y-m-d H:i:s');
        $end = (new \DateTime($endDate . ' 23:59:59'))->format('Y-m-d H:i:s');

        // 🎯 Tâches dans la plage de dates sélectionnée
        $taches = clone $qb;
        $taches->andWhere('t.dateFin BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end);
        $tachesExecution = $taches->getQuery()->getResult();

        // ➕ Anciennes tâches non Terminés (avant la plage)
        $tachesAnciennes = clone $qb;
        $tachesAnciennes->andWhere('t.dateFin < :start')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('start', $start)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);
        $tachesAvant = $tachesAnciennes->getQuery()->getResult();

        // 🔁 Fusion dans execution
        $executionResults = $this->formatTaches(array_merge($tachesExecution, $tachesAvant));

        // 🔮 Tâches en perspective (à venir)
        $startNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+1 day')->format('Y-m-d H:i:s');
        $endNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+7 days')->format('Y-m-d 23:59:59');

        $tachesNext = clone $qb;
        $tachesNext->andWhere('t.dateFin BETWEEN :startNext AND :endNext')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('startNext', $startNext)
            ->setParameter('endNext', $endNext)
            ->setParameter('statutsExclus', ['Terminé', 'Fait']);

        $perspectiveResults = $this->formatTaches($tachesNext->getQuery()->getResult(), false);
    } else {
        // Aucun filtrage temporel => juste toutes les tâches exécutées
        $executionResults = $this->formatTaches($qb->getQuery()->getResult());
        $perspectiveResults = [];
    }

    return [
        'execution' => $executionResults,
        'perspective' => $perspectiveResults
    ];
}



public function suiviToutesTachesParDepartement(
    string $startDate,
    string $endDate,
    EntityManagerInterface $em
): array {
    $start = (new \DateTime($startDate . ' 00:00:00'))->format('Y-m-d H:i:s');
    $end = (new \DateTime($endDate . ' 23:59:59'))->format('Y-m-d H:i:s');
    $startNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+1 day')->format('Y-m-d H:i:s');
    $endNext = (new \DateTime($endDate . ' 00:00:00'))->modify('+7 days')->format('Y-m-d 23:59:59');

    // Base QueryBuilder
    $qb = $this->createQueryBuilder('t')
        ->leftJoin('t.responsable', 'r')
        ->leftJoin('t.livrable', 'l')
        ->leftJoin('r.userRoles', 'ur')
        ->leftJoin('ur.role', 'role')
        ->leftJoin('role.IdDepartement', 'dep')
        ->leftJoin('t.projet', 'p')
        ->where('t.isDelete = false');

    // 🎯 Tâches du range sélectionné
    $qbExecution = clone $qb;
    $qbExecution->andWhere('t.dateFin BETWEEN :start AND :end')
        ->setParameter('start', $start)
        ->setParameter('end', $end);
    $tachesExecution = $qbExecution->getQuery()->getResult();

    // ➕ Tâches précédentes non Terminés
    $qbAnciennes = clone $qb;
    $qbAnciennes->andWhere('t.dateFin < :start')
        ->andWhere('t.statut NOT IN (:statutsExclus)')
        ->andWhere('t.isArchive = false')
        ->setParameter('start', $start)
        ->setParameter('statutsExclus', ['Terminé', 'Fait', 'Archive']);
    $tachesAnciennes = $qbAnciennes->getQuery()->getResult();

    // 🔁 Fusion dans execution
    $tachesExecution = array_merge($tachesExecution, $tachesAnciennes);

    // 🔮 Tâches en perspective
    $qbPerspective = clone $qb;
    $qbPerspective->andWhere('t.dateFin BETWEEN :startNext AND :endNext')
        ->andWhere('t.statut NOT IN (:statutsExclus)')
        ->setParameter('startNext', $startNext)
        ->setParameter('endNext', $endNext)
        ->setParameter('statutsExclus', ['Terminé', 'Fait', 'Archive']);
    $tachesPerspective = $qbPerspective->getQuery()->getResult();

    // Formatage
    $formatTaches = function (array $taches): array {
        return array_map(function ($tache) {
            $isArchived = $tache->getIsArchive();
            return [
                'projet' => $tache->getProjet()?->getName(),
                'tache' => $tache->getNomTache(),
                'livrable' => $tache->getLivrable()?->getNomLivrable(),
                'date_debut' => $tache->getDateDebut()?->format('Y-m-d'),
                'date_fin' => $tache->getDateFin()?->format('Y-m-d'),
                'responsable' => $tache->getResponsable()?->getLastName(),
                'statut' => $isArchived ? 'Archivée' : $tache->getStatut()
            ];
        }, $taches);
    };

    // 💼 Initialiser les départements
    $departements = $em->getRepository(Departement::class)->findAllDepartement();
    $grouped = [];
    foreach ($departements as $dep) {
        $grouped[$dep['nameDepartement']] = ['execution' => [], 'perspective' => []];
    }

    // 👥 Fusion des tâches dans leur département
    $mergeIntoGrouped = function (array $taches, string $key) use (&$grouped, $formatTaches) {
        foreach ($taches as $tache) {
            $depName = 'Sans Département';
            $responsable = $tache->getResponsable();
            if ($responsable) {
                $userRoles = $responsable->getUserRoles();
                if ($userRoles instanceof \Doctrine\Common\Collections\Collection && !$userRoles->isEmpty()) {
                    $role = $userRoles->first()->getRole();
                    if ($role && $role->getIdDepartement()) {
                        $depName = $role->getIdDepartement()->getNameDepartement() ?? 'Sans Département';
                    }
                }
            }

            if (!isset($grouped[$depName])) {
                $grouped[$depName] = ['execution' => [], 'perspective' => []];
            }

            $grouped[$depName][$key][] = $formatTaches([$tache])[0];
        }
    };

    $mergeIntoGrouped($tachesExecution, 'execution');
    $mergeIntoGrouped($tachesPerspective, 'perspective');

    // 🔄 Récupérer les utilisateurs sous CCCG ou RH
    $getAllSubUserIdsByPoste = function (int $posteId) use ($em) {
        $roleRepo = $em->getRepository(Role::class);
        $userRoleRepo = $em->getRepository(UserRole::class);
        $poste = $roleRepo->find($posteId);

        $userIds = [];

        $getSubs = function ($role) use (&$getSubs, $roleRepo) {
            $subs = $roleRepo->findBy(['posteSup' => $role]);
            $all = [];
            foreach ($subs as $r) {
                $all[] = $r;
                $all = array_merge($all, $getSubs($r));
            }
            return $all;
        };

        $roles = array_merge([$poste], $getSubs($poste));

        foreach ($roles as $role) {
            $userRoles = $userRoleRepo->findBy(['role' => $role]);
            foreach ($userRoles as $ur) {
                $userIds[] = $ur->getUser()->getId();
            }
        }

        return array_unique($userIds);
    };

    $filterByUserIds = function (array $taches, array $userIds): array {
        return array_filter($taches, function ($t) use ($userIds) {
            return $t->getResponsable() && in_array($t->getResponsable()->getId(), $userIds);
        });
    };

    // 🔁 CCCG = poste 26
    $cccgUserIds = $getAllSubUserIdsByPoste(26);
    $cccgExec = $filterByUserIds($tachesExecution, $cccgUserIds);
    $cccgPersp = $filterByUserIds($tachesPerspective, $cccgUserIds);
    $grouped['CCCG']['execution'] = array_values($formatTaches($cccgExec));
    $grouped['CCCG']['perspective'] = array_values($formatTaches($cccgPersp));

    // 🔁 RH = poste 24
    $rhUserIds = $getAllSubUserIdsByPoste(24);
    $rhExec = $filterByUserIds($tachesExecution, $rhUserIds);
    $rhPersp = $filterByUserIds($tachesPerspective, $rhUserIds);
    $grouped['RH']['execution'] = array_values($formatTaches($rhExec));
    $grouped['RH']['perspective'] = array_values($formatTaches($rhPersp));

    return $grouped;
}










    // Méthode pour archiver une tâche
    public function Archive(Tache $tache): void
    {
        $tache->setIsArchive(true); // Modifier l'état d'archivage
        $this->entityManager->persist($tache);
        $this->entityManager->flush(); // Enregistrer en base de données
    }

    public function Restore(Tache $tache): void
    {
        $tache->setIsArchive(false); // Rétablir la tâche
        $this->entityManager->persist($tache);
        $this->entityManager->flush();
    }


    public function archiveByLivrable(int $livrableId): void
    {
        $qb = $this->createQueryBuilder('t')
            ->update(Tache::class, 't')
            ->set('t.isArchive', ':archive')
            ->where('t.livrable = :livrableId')
            ->setParameter('archive', true)
            ->setParameter('livrableId', $livrableId);

        $qb->getQuery()->execute();
    }

    public function findAllTacheGroupedByStatut(Request $request): array
    {
        $projet = (int) $request->query->get('projet', null);

        $queryBuilder = $this->createQueryBuilder('t')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.projet = :projet')
            ->setParameter('isDelete', false)
            ->setParameter('projet', $projet)
            ->orderBy('t.updatedAt', 'DESC')
            ->setMaxResults(100);

        $tasks = $queryBuilder->getQuery()->getResult();

        // Liste des statuts visibles + groupe Archives
        $statutsOrdre = ['Pas Commencé', 'En Cours', 'Bloqué', 'Fait', 'Terminé', 'Archives'];

        // Initialiser tous les groupes
        $grouped = array_fill_keys($statutsOrdre, []);

        foreach ($tasks as $task) {
            if ($task->getIsArchive()) {
                $grouped['Archives'][] = $task;
            } else {
                $statut = $task->getStatut();
                if (isset($grouped[$statut])) {
                    $grouped[$statut][] = $task;
                }
            }
        }

        return $grouped;
    }



    
    public function findActiveTacheForPeriod($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin): ?Tache
    {
        $qb = $this->createQueryBuilder('t')
            ->where('t.livrable = :livrable')
            ->andWhere('t.listeTache = :listeTache')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('t.dateDebut >= :start')
            ->andWhere('t.dateDebut <= :end')
            ->setParameter('livrable', $livrable)
            ->setParameter('listeTache', $listeTache)
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
            ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'));

        return $qb->setMaxResults(1)
                  ->getQuery()
                  ->getOneOrNullResult();
    }

    public function findActiveTacheForUserPeriod($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin, $user): ?Tache
    {
        $qb = $this->createQueryBuilder('t')
            ->where('t.livrable = :livrable')
            ->andWhere('t.listeTache = :listeTache')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('t.dateDebut >= :start')
            ->andWhere('t.dateDebut <= :end')
            ->setParameter('livrable', $livrable)
            ->setParameter('listeTache', $listeTache)
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
            ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'));

        if ($user) {
            $qb->andWhere('t.responsable = :user')
               ->setParameter('user', $user);
        } else {
            $qb->andWhere('t.responsable IS NULL');
        }

        return $qb->setMaxResults(1)
                  ->getQuery()
                  ->getOneOrNullResult();
    }

    public function findDeletedTacheForUserPeriod($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin, $responsable = null): ?Tache
    {
        $qb = $this->createQueryBuilder('t')
            ->where('t.livrable = :livrable')
            ->andWhere('t.listeTache = :listeTache')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('t.dateDebut >= :start')
            ->andWhere('t.dateFin <= :end')
            ->setParameter('livrable', $livrable)
            ->setParameter('listeTache', $listeTache)
            ->setParameter('isDelete', true)
            ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
            ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'));

        if ($responsable !== null) {
            $qb->andWhere('t.responsable = :responsable')
            ->setParameter('responsable', $responsable);
        } else {
            $qb->andWhere('t.responsable IS NULL');
        }

        return $qb->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();
    }

    public function markTasksWithoutDatesAsDeleted($livrable, $listeTache, $responsable = null): void
    {
        $qb = $this->createQueryBuilder('t')
            ->where('t.livrable = :livrable')
            ->andWhere('t.listeTache = :listeTache')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('t.dateDebut IS NULL OR t.dateFin IS NULL')
            ->setParameter('livrable', $livrable)
            ->setParameter('listeTache', $listeTache)
            ->setParameter('isArchive', false);

        if ($responsable !== null) {
            $qb->andWhere('t.responsable = :responsable')
               ->setParameter('responsable', $responsable);
        } else {
            $qb->andWhere('t.responsable IS NULL');
        }

        $taches = $qb->getQuery()->getResult();

        foreach ($taches as $tache) {
            $tache->setDelete(true);
            $this->getEntityManager()->persist($tache);
        }
    }


    // public function findActiveTacheForSubmission($submissionId, $user): ?Tache
    // {
    //     return $this->createQueryBuilder('t')
    //         ->where('t.submissionId = :submissionId')
    //         ->andWhere('t.responsable = :user')
    //         ->andWhere('t.isDelete = :isDelete')
    //         ->andWhere('t.isArchive = :isArchive')
    //         ->setParameter('submissionId', $submissionId)
    //         ->setParameter('user', $user)
    //         ->setParameter('isDelete', false)
    //         ->setParameter('isArchive', false)
    //         ->setMaxResults(1)
    //         ->getQuery()
    //         ->getOneOrNullResult();
    // }



    public function deleteTasksWithoutDates(): void
    {
        $taches = $this->createQueryBuilder('t')
            ->where('t.isDelete = :isDelete')
            ->andWhere('t.isArchive = :isArchive')
            ->andWhere('t.dateDebut IS NULL OR t.dateFin IS NULL')
            ->setParameter('isDelete', false)
            ->setParameter('isArchive', false)
            ->getQuery()
            ->getResult();

        foreach ($taches as $tache) {
            $this->getEntityManager()->remove($tache);
        }
    }



    public function hasAnyTacheExistante($livrable, $listeTache): bool
    {
        return $this->createQueryBuilder('t')
            ->select('count(t.id)')
            ->where('t.livrable = :livrable')
            ->andWhere('t.listeTache = :listeTache')
            ->andWhere('t.isDelete = false')
            ->setParameter('livrable', $livrable)
            ->setParameter('listeTache', $listeTache)
            ->getQuery()
            ->getSingleScalarResult() > 0;
    }


    
    public function countMyTache($responsable = null): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = :is_delete')
            ->andWhere('t.isArchive = false')
            ->andWhere('t.responsable = :responsable')
            ->setParameter('is_delete', 0)
            ->setParameter('responsable', $responsable)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countExecuteTache($responsable = null): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = :is_delete')
            ->andWhere('t.isArchive = false')
            ->andWhere('t.responsable = :responsable')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('is_delete', 0)
            ->setParameter('responsable', $responsable)
            ->setParameter('statutsExclus', ['Terminé', 'Fait'])
            ->getQuery()
            ->getSingleScalarResult();
    }

    


    
    
    public function countTasksByUserAndPeriod(int $userId, \DateTime $start, \DateTime $end): int
{
    $endOfDay = clone $end;
    $endOfDay->setTime(23, 59, 59);

    return $this->createQueryBuilder('t')
        ->select('COUNT(t.id)')
        ->where('t.responsable = :user')
        ->andWhere('t.isDelete = false')
        ->andWhere('(t.isArchive = false AND t.dateFin <= :endOfDay) OR (t.isArchive = true AND t.dateFin BETWEEN :start AND :endOfDay)')
        ->setParameter('user', $userId)
        ->setParameter('start', $start)
        ->setParameter('endOfDay', $endOfDay)
        ->getQuery()
        ->getSingleScalarResult();
}
    
    public function countCompletedTasksByUserAndPeriod(int $userId, \DateTime $start, \DateTime $end): int
    {
        $endOfDay = clone $end;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('COUNT(DISTINCT t.id)')
            ->where('t.responsable = :user')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :start AND :endOfDay OR t.updatedAt BETWEEN :start AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('user', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait', 'Archive'])
            ->setParameter('start', $start)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countDelayedTasksByUserAndPeriod(int $userId, \DateTime $start, \DateTime $end): int
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0); // Début de la journée actuelle

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.responsable = :user')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :end')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false') // Exclure les tâches archivées des retardées
            ->setParameter('user', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countPerspectiveTasksByUserAndPeriod(int $userId, \DateTime $start, \DateTime $end): int
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0); // Début de la journée actuelle

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.responsable = :user')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin >= :end')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false') // Exclure les tâches archivées des perspectives
            ->setParameter('user', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRealizedTasksByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        $endOfDay = clone $endDate;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.responsable = :userId')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :startDate AND :endOfDay OR t.updatedAt BETWEEN :startDate AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('userId', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('startDate', $startDate)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getResult();
    }

    public function findDelayedTasksByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0); // Début de la journée actuelle

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.responsable = :userId')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userId', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findPerspectiveTasksByUserAndPeriod(int $userId, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0); // Début de la journée actuelle

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.responsable = :userId')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin > :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userId', $userId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }



    public function countTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        $endOfDay = clone $endDate;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.isDelete = false')
            ->andWhere('(t.isArchive = false AND t.dateFin <= :endOfDay) OR (t.isArchive = true AND t.dateFin BETWEEN :startDate AND :endOfDay)')
            ->setParameter('userIds', $userIds)
            ->setParameter('startDate', $startDate)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCompletedTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        $endOfDay = clone $endDate;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('COUNT(DISTINCT t.id)')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :startDate AND :endOfDay OR t.updatedAt BETWEEN :startDate AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('startDate', $startDate)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countDelayedTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countPerspectiveTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): int
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin >= :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRealizedTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): array
    {
        $endOfDay = clone $endDate;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('t, p, r')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.responsable', 'r')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :startDate AND :endOfDay OR t.updatedAt BETWEEN :startDate AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('startDate', $startDate)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getResult();
    }

    public function findDelayedTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->select('t, p, r')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.responsable', 'r')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findPerspectiveTasksByDepartmentAndPeriod(array $userIds, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->select('t, p, r')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('t.responsable', 'r')
            ->where('t.responsable IN (:userIds)')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin > :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('userIds', $userIds)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }



    //tache par projet

    
    public function countTasksByProjectAndPeriod(int $projectId, \DateTime $start, \DateTime $end): int
{
    $endOfDay = clone $end;
    $endOfDay->setTime(23, 59, 59);

    return $this->createQueryBuilder('t')
        ->select('COUNT(t.id)')
        ->where('t.projet = :project')
        ->andWhere('t.isDelete = false')
        ->andWhere('(t.isArchive = false AND t.dateFin <= :endOfDay) OR (t.isArchive = true AND t.dateFin BETWEEN :start AND :endOfDay)')
        ->setParameter('project', $projectId)
        ->setParameter('start', $start)
        ->setParameter('endOfDay', $endOfDay)
        ->getQuery()
        ->getSingleScalarResult();
}

    public function countCompletedTasksByProjectAndPeriod(int $projectId, \DateTime $start, \DateTime $end): int
    {
        $endOfDay = clone $end;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('COUNT(DISTINCT t.id)')
            ->where('t.projet = :project')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :start AND :endOfDay OR t.updatedAt BETWEEN :start AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('start', $start)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countDelayedTasksByProjectAndPeriod(int $projectId, \DateTime $start, \DateTime $end): int
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.projet = :project')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :end')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('project', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countPerspectiveTasksByProjectAndPeriod(int $projectId, \DateTime $start, \DateTime $end): int
    {
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.projet = :project')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin > :end')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('project', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findRealizedTasksByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        $endOfDay = clone $endDate;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.projet = :projectId')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :startDate AND :endOfDay OR t.updatedAt BETWEEN :startDate AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('projectId', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('startDate', $startDate)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getResult();
    }

    public function findDelayedTasksByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.projet = :projectId')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin < :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('projectId', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    
    public function findArchiveByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        $now = new \DateTime();
        $now->setTime(0, 0, 0);

        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.projet = :projectId')
            ->andWhere('t.dateDebut BETWEEN :start AND :end')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = true')
            ->setParameter('projectId', $projectId)
            ->setParameter('start', $startDate)
            ->setParameter('end', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function findPerspectiveTasksByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): array
    {
        return $this->createQueryBuilder('t')
            ->leftJoin('t.projet', 'p')->addSelect('p')
            ->leftJoin('t.actualites', 'a')->addSelect('a')
            ->leftJoin('t.responsable', 'u')->addSelect('u')
            ->where('t.projet = :projectId')
            ->andWhere('t.statut NOT IN (:statuts)')
            ->andWhere('t.dateFin > :endDate')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->setParameter('projectId', $projectId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getResult();
    }

    public function countTasksByLivrableAndPeriod(int $livrableId, \DateTime $start, \DateTime $end): int
    {
        $endOfDay = clone $end;
        $endOfDay->setTime(23, 59, 59);
    
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.livrable = :livrable')
            ->andWhere('t.isDelete = false')
            ->andWhere('(t.isArchive = false AND t.dateFin <= :endOfDay) OR (t.isArchive = true AND t.dateFin BETWEEN :start AND :endOfDay)')
            ->setParameter('livrable', $livrableId)
            ->setParameter('start', $start)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCompletedTasksByLivrableAndPeriod(int $livrableId, \DateTime $start, \DateTime $end): int
    {
        $endOfDay = clone $end;
        $endOfDay->setTime(23, 59, 59);

        return $this->createQueryBuilder('t')
            ->select('COUNT(DISTINCT t.id)')
            ->where('t.livrable = :livrable')
            ->andWhere('(t.statut IN (:statuts) OR (t.isArchive = true AND t.statut IN (:statuts)))')
            ->andWhere('(t.dateFin BETWEEN :start AND :endOfDay OR t.updatedAt BETWEEN :start AND :endOfDay)')
            ->andWhere('t.isDelete = false')
            ->setParameter('livrable', $livrableId)
            ->setParameter('statuts', ['Terminé', 'Fait'])
            ->setParameter('start', $start)
            ->setParameter('endOfDay', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }










    
    public function countTasksByProjet(int $projetId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $endOfDay = clone $periodEnd;
    
        return $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = false')
            ->andWhere('t.projet = :projet')
            ->andWhere('((t.isArchive = false AND t.dateFin <= :fin) OR (t.isArchive = true AND t.dateFin BETWEEN :debut AND :fin))')
            ->setParameter('projet', $projetId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $endOfDay)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function countCompletedTasksByProjet(int $projetId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = false')
            ->andWhere('t.projet = :projet')
            ->andWhere('t.dateDebut <= :fin')
            ->andWhere('t.dateFin >= :debut')
            ->andWhere('t.statut IN (:termine) OR t.isArchive = true')
            ->setParameter('projet', $projetId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('termine', ['Terminé', 'Archive', 'Fait']);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function countDelayedTasksByProjet(int $projetId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.isDelete = false')
            ->andWhere('t.projet = :projet')
            ->andWhere('t.dateDebut <= :fin')
            ->andWhere('t.dateFin >= :debut')
            ->andWhere('t.dateFin < :now')
            ->andWhere('t.statut IN (:nonExecute)')
            ->setParameter('projet', $projetId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('nonExecute', ['Pas Commencé', 'En cours', 'Bloqué']);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function countTasksByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
{
    $endOfDay = clone $periodEnd;

    return $this->createQueryBuilder('t')
        ->select('COUNT(t.id)')
        ->leftJoin('t.projet', 'p')
        ->leftJoin('p.Programme', 'pg')
        ->where('t.isDelete = false')
        ->andWhere('pg.id = :programme')
        ->andWhere('((t.isArchive = false AND t.dateFin <= :fin) OR (t.isArchive = true AND t.dateFin BETWEEN :debut AND :fin))')
        ->setParameter('programme', $programmeId)
        ->setParameter('debut', $periodStart)
        ->setParameter('fin', $endOfDay)
        ->getQuery()
        ->getSingleScalarResult();
}

    public function countCompletedTasksByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('t.isDelete = false')
            ->andWhere('pg.id = :programme')
            ->andWhere('t.dateDebut <= :fin')
            ->andWhere('t.dateFin >= :debut')
            ->andWhere('t.statut IN (:termine) OR t.isArchive = true')
            ->setParameter('programme', $programmeId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('termine', ['Terminé', 'Archive', 'Fait']);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function countDelayedTasksByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $qb = $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->leftJoin('t.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('t.isDelete = false')
            ->andWhere('pg.id = :programme')
            ->andWhere('t.dateDebut <= :fin')
            ->andWhere('t.dateFin >= :debut')
            ->andWhere('t.dateFin < :now')
            ->andWhere('t.statut IN (:nonExecute)')
            ->setParameter('programme', $programmeId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('nonExecute', ['Pas Commencé', 'En cours', 'Bloqué']);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }
    

    /**
 * Trouve une tâche archivée pour un utilisateur, un livrable et une période donnée.
 *
 * @param mixed $livrable
 * @param mixed $listeTache
 * @param \DateTime $dateDebut
 * @param \DateTime $dateFin
 * @param mixed|null $user
 * @return Tache|null
 */
public function findArchivedTacheForUserPeriod($livrable, $listeTache, \DateTime $dateDebut, \DateTime $dateFin, $user = null): ?Tache
{
    $qb = $this->createQueryBuilder('t')
        ->where('t.livrable = :livrable')
        ->andWhere('t.listeTache = :listeTache')
        ->andWhere('t.isArchive = :isArchive')
        ->andWhere('t.dateDebut >= :start')
        ->andWhere('t.dateDebut <= :end')
        ->setParameter('livrable', $livrable)
        ->setParameter('listeTache', $listeTache)
        ->setParameter('isArchive', true)
        ->setParameter('start', $dateDebut->format('Y-m-d 00:00:00'))
        ->setParameter('end', $dateFin->format('Y-m-d 23:59:59'));

    if ($user) {
        $qb->andWhere('t.responsable = :user')
           ->setParameter('user', $user);
    } else {
        $qb->andWhere('t.responsable IS NULL');
    }

    return $qb->setMaxResults(1)
              ->getQuery()
              ->getOneOrNullResult();
}
    


    // public function findAllTachebyUser(Request $request): array
    // {
    //     $responsable = (int) $request->query->get('responsable', null);

    //     $queryBuilder = $this->createQueryBuilder('t')
    //         ->select('t')
    //         ->leftJoin('t.responsable', 'u') // Associe les tâches aux livrables
    //         ->andWhere('t.isDelete = :isDelete')
    //         ->andWhere('u.id = :responsable')
    //         ->setParameter('responsable', $responsable)
    //         ->setParameter('isDelete', false)
    //         ->orderBy('t.id', 'ASC') // Tri par ID (optionnel)
    //     ;

    //     $items = $queryBuilder
    //         ->getQuery()
    //         ->getResult();

    //     return [
    //         'Taches' => $items,
    //     ];
    // }


    //    /**
    //     * @return Tache[] Returns an array of Tache objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('t.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Tache
    //    {
    //        return $this->createQueryBuilder('t')
    //            ->andWhere('t.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}