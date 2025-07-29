<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Projet;
use App\Exception\InvalidArgumentException;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Projet>
 */
class ProjetRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $em;
    public function __construct(ManagerRegistry $registry, EntityManagerInterface $em)
    {
        parent::__construct($registry, Projet::class);
        $this->em = $em;
    }


    public function findProjetWithDelegues(int $id): ?array
    {
        // Récupérer le projet
        $projet = $this->createQueryBuilder('p')
            ->where('p.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();

        if (!$projet) {
            return null;
        }

        // Décoder le JSON des IDs des gestionnaires délégués
        $delegueIds = $projet->getGestionnaireDelegue(); // Pas besoin de json_decode
        if (!is_array($delegueIds)) {
            $delegueIds = json_decode($delegueIds, true);
        }

        $delegues = [];
        if (!empty($delegueIds)) {
            $delegues = $this->em->getRepository(\App\Entity\Core\User::class)
                ->createQueryBuilder('u')
                ->where('u.id IN (:ids)')
                ->setParameter('ids', $delegueIds)
                ->getQuery()
                ->getResult();
        }

        return [
            'projet' => $projet,
            'delegues' => $delegues
        ];
    }









    public function getGestionnairesDelegues(Projet $projet): array
    {
        // Récupère le JSON ou tableau des IDs de gestionnaires délégués
        $gestionnairesIds = $projet->getGestionnaireDelegue();

        // Si c'est du JSON stocké en string :
        if (is_string($gestionnairesIds)) {
            $decoded = json_decode($gestionnairesIds, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $gestionnairesIds = $decoded;
            } else {
                return []; // En cas d'erreur de décodage JSON
            }
        }

        if (empty($gestionnairesIds) || !is_array($gestionnairesIds)) {
            return [];
        }

        // Récupérer les Users à partir des IDs
        return $this->getEntityManager()->getRepository(\App\Entity\Core\User::class)
            ->createQueryBuilder('u')
            ->where('u.id IN (:ids)')
            ->setParameter('ids', $gestionnairesIds)
            ->getQuery()
            ->getResult();
    }

    public function findAllProjet2(): array
    {
        $annee = (int) date('Y');
        return $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->leftJoin('p.Programme', 'pg')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->andWhere('pg.anneeFiscale = :annee')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true)
            ->setParameter('annee', $annee)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }
    public function findAllProjet(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

   public function findMontantProjet(): int
    {
        $annee = (int) date('Y');

        return (int) $this->createQueryBuilder('p')
            ->select('COALESCE(SUM(p.montant), 0)')
            ->leftJoin('p.Programme', 'pg')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->andWhere('pg.nomProgramme = :nomProgramme')
            ->andWhere('pg.anneeFiscale = :annee')
            ->setParameter('annee', $annee)
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true)
            ->setParameter('nomProgramme', 'PROGRAMME PRODUCTION')
            ->getQuery()
            ->getSingleScalarResult(); // retourne bien un int
    }

    
    /**
     * Retrieves the total amount of projects within a given period and fiscal year.
     *
     * @param DateTimeImmutable $periodStart Start of the period
     * @param DateTimeImmutable $periodEnd End of the period
     * @param int $anneeFiscale Fiscal year
     * @return array Array of project amounts
     */
  

    /**
     * Retrieves the total amount of projects for the current fiscal year and "PROGRAMME PRODUCTION".
     *
     * @return int Total amount of projects
     */


    public function findInfosProjet(?Request $request = null): array
    {
        $year = $request ? (string) $request->query->get('year', date('Y')) : date('Y');

        $queryBuilder = $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->leftJoin('p.Programme', 'pg') // Inclut tous les programmes
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true);

        if ($year) {
            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year);
        }

        return $queryBuilder->getQuery()->getResult();
    }




    // public function findAllProjet(): array
    // {
    //     return $this->createQueryBuilder('p')
    //         ->select('p')
    //         ->where('p.isDelete = :isDelete')
    //         ->andWhere('p.isProjetDCAO = :isProjetDCAO')
    //         ->andWhere('p.isActif = :isActif')
    //         ->setParameter('isDelete', false)
    //         ->setParameter('isProjetDCAO', false)
    //         ->setParameter('isActif', true)
    //         ->getQuery()
    //         ->getResult(); // Retourne un tableau d'utilisateurs
    // }
    public function findAllDCAO(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', true)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function findclosed(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isActif = :isActif')
            ->setParameter('isDelete', false)
            ->setParameter('isActif', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    public function countDeleteProjet(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $programme = (int) $request->query->get('programme', null);
        $indicateur = (int) $request->query->get('indicateur', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $isProjetDCAO = $request->query->get('is_dcao', 'false'); // Filtrage par suppression
        $isActif = $request->query->get('is_actif', 'true'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year', date('Y'));            // Filtrage par date de fin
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
        $queryBuilder = $this->createQueryBuilder('p')

            ->select('p')
            ->leftJoin('p.Programme', 'pg') // Inclut tous les comptesp
            ->leftJoin('p.indicateur', 'i') // Inclut tous les comptesp
            ->groupBy('p.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("p.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('p.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('p.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('p.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('p.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {

            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year)
            ;
        }

        // Filtrage par isActif
        if ($isActif == 'false') {
            $queryBuilder->andWhere('p.isActif = :isActif')
                ->setParameter('isActif', false);
        } elseif ($isActif == 'true') {
            $queryBuilder->andWhere('p.isActif = :isActif')
                ->setParameter('isActif', true);
        }
        // Filtrage par isProjetDCAO
        if ($isProjetDCAO == 'false') {
            $queryBuilder->andWhere('p.isProjetDCAO = :isProjetDCAO')
                ->setParameter('isProjetDCAO', false);
        } elseif ($isProjetDCAO == 'true') {
            $queryBuilder->andWhere('p.isProjetDCAO = :isProjetDCAO')
                ->setParameter('isProjetDCAO', true);
        }


        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($programme) {
            $queryBuilder->andWhere('pg.id = :programme')
                ->setParameter('programme', $programme);
        }

        if ($indicateur) {
            $queryBuilder->andWhere('i.id = :indicateur')
                ->setParameter('indicateur', $indicateur);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('p.id', $orderBy)      // Tri par date de création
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

        // Pour chaque projet récupéré, on ajoute les gestionnaires délégués
        // $projetsWithDelegues = [];
        // foreach ($items as $projet) {
        //     $delegues = $this->getGestionnairesDelegues($projet);
        //     $projetsWithDelegues[] = [
        //         'projet' => $projet,
        //         'delegues' => $delegues
        //     ];
        // }

        // foreach ($items as $projet) {
        //     $delegues = $this->getGestionnairesDelegues($projet);
        //     $projet->delegues = $delegues; // Injection directe
        // }


        $projetsWithDelegues = [];
        foreach ($items as $projet) {
            // Récupère les gestionnaires délégués (Users)
            $delegues = $this->getGestionnairesDelegues($projet);

            // Construit un tableau de délégués avec uniquement les infos nécessaires
            $deleguesData = [];
            foreach ($delegues as $delegue) {
                $deleguesData[] = [
                    'id' => $delegue->getId(),
                    'lastName' => $delegue->getLastName(),
                    'firstName' => $delegue->getFirstName(), // si tu veux ajouter le prénom
                ];
            }

            // Ajoute le projet avec les délégués formatés
            $projetsWithDelegues[] = [
                'id' => $projet->getId(),
                'name' => $projet->getName(),
                'budgetObjectif' => $projet->getBudgetObjectif(),
                'projetAssocier' => $projet->getProjetAssocier(),
                'client' => $projet->getClient(),
                'montant' => $projet->getMontant(),
                'dateDebut' => $projet->getDateDebut(),
                'dateFin' => $projet->getDateFin(),
                'ficheValidation' => $projet->getFicheValidation(),
                'gestionnaire' => $projet->getGestionnaire(),
                'superviseur' => $projet->getSuperviseur(),
                'indicateur' => $projet->getIndicateur(),
                'programme' => $projet->getProgramme(),
                'duree' => $projet->getDuree(),
                'isActif' => $projet->isActif(),
                'isProjetDCAO' => $projet->isProjetDCAO(),
                'groupeTravail' => $projet->getGroupeTravail(),
                // Injecte les délégués récupérés (utilisateurs complets)
                'delegues' => $deleguesData
            ];
        }


        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Projet' => $projetsWithDelegues,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }


    public function getDureesPrevisionnellesProjetsDeLAnnee(): array
{
    $annee = (int) date('Y');

    $qb = $this->createQueryBuilder('p')
        ->select(
            'p.id',
            'p.name',
            'p.dateDebut',
            'p.dateFin',
            'programme.nomProgramme',
            'programme.anneeFiscale'
        )
        ->leftJoin('p.Programme', 'programme')
        ->where('p.isDelete = false')
        ->andWhere('programme.isDelete = false')
        ->andWhere('programme.nomProgramme = :nomProgramme')
        ->andWhere('programme.anneeFiscale = :annee')
        ->setParameter('nomProgramme', 'PROGRAMME PRODUCTION')
        ->setParameter('annee', $annee);

    $projets = $qb->getQuery()->getArrayResult();

    $resultats = [];

    foreach ($projets as $projet) {
        $dateDebut = $projet['dateDebut'];
        $dateFin = $projet['dateFin'];

        if ($dateDebut instanceof \DateTime) {
            $dateDebut = \DateTimeImmutable::createFromMutable($dateDebut);
        }

        if ($dateFin instanceof \DateTime) {
            $dateFin = \DateTimeImmutable::createFromMutable($dateFin);
        }

        $dureeJours = null;
        $dureeLisible = null;

        if ($dateDebut && $dateFin) {
            $interval = $dateDebut->diff($dateFin);

            $dureeJours = $interval->days;

            // Calcule le total de mois
            $totalMonths = ($interval->y * 12) + $interval->m;

            if (
                $dateDebut->format('Y-m-d') === "$annee-01-01" &&
                $dateFin->format('Y-m-d') === "$annee-12-31"
            ) {
                $totalMonths = 12;
                $interval->d = 0;
            }

            $dureeLisible = $totalMonths . ' mois';
            if ($interval->d > 0) {
                $dureeLisible .= ' ' . $interval->d . ' jours';
            }
        }

        $resultats[] = [
            'projet_id' => $projet['id'],
            'libelle_projet' => $projet['name'],
            'annee_fiscale' => $projet['anneeFiscale'],
            'date_debut' => $dateDebut?->format('Y-m-d'),
            'date_fin' => $dateFin?->format('Y-m-d'),
            'duree_jours' => $dureeJours,
            'duree_lisible' => $dureeLisible,
        ];
    }

    return $resultats;
}


public function getStatistiquesProjetsAnnuels(): array
{
    $annee = (new \DateTime())->format('Y');
    $debutAnnee = new \DateTime("$annee-01-01");
    $finAnnee = new \DateTime("$annee-12-31");

    $resultats = $this->createQueryBuilder('p')
        ->select([
            'p.id AS projetId',
            'p.name AS nomProjet',
            'g.lastName AS nomGestionnaire',
            'p.dateFin AS dateFin',
            'SUM(CASE WHEN t.isDelete = false THEN 1 ELSE 0 END) AS totalTaches',
            'SUM(CASE WHEN (t.statut IN (:termine) OR t.isArchive = true) AND t.isDelete = false THEN 1 ELSE 0 END) AS nbTachesTerminees',
            'SUM(CASE WHEN t.statut IN (:nonExecute) AND t.isDelete = false THEN 1 ELSE 0 END) AS nbTachesNonExecutees'
        ])
        ->leftJoin('p.taches', 't')
        ->leftJoin('p.gestionnaire', 'g')
        ->leftJoin('p.Programme', 'programme')
        ->andWhere('p.isDelete = false')
        ->andWhere('programme.anneeFiscale = :annee')
        ->groupBy('p.id')
        ->setParameter('annee', $annee)
        ->setParameter('termine', ['Terminé', 'Archivée', 'Fait'])
        ->setParameter('nonExecute', ['Pas Commencé', 'En cours', 'Bloqué'])
        ->getQuery()
        ->getArrayResult();

    // Calcul du pourcentage en PHP
    foreach ($resultats as &$projet) {
        $total = (int) $projet['totalTaches'];
        $terminees = (int) $projet['nbTachesTerminees'];
        $projet['pourcentage'] = $total > 0 ? round(($terminees * 100) / $total, 2) : 0.0;
    }

    return $resultats;
}


public function findMontantProjetByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): int
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COALESCE(SUM(p.montant), 0)')
            ->leftJoin('p.Programme', 'pg')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->andWhere('p.dateDebut <= :fin')
            ->andWhere('p.dateFin >= :debut')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function getDureesPrevisionnellesProjetsByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select(
                'p.id',
                'p.name',
                'p.dateDebut',
                'p.dateFin',
                'programme.nomProgramme',
                'programme.anneeFiscale'
            )
            ->leftJoin('p.Programme', 'programme')
            ->where('p.isDelete = false')
            ->andWhere('programme.isDelete = false')
            ->andWhere('p.dateDebut <= :fin')
            ->andWhere('p.dateFin >= :debut')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('programme.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $projets = $qb->getQuery()->getArrayResult();
        $resultats = [];

        foreach ($projets as $projet) {
            $dateDebut = $projet['dateDebut'];
            $dateFin = $projet['dateFin'];

            if ($dateDebut instanceof \DateTime) {
                $dateDebut = \DateTimeImmutable::createFromMutable($dateDebut);
            }

            if ($dateFin instanceof \DateTime) {
                $dateFin = \DateTimeImmutable::createFromMutable($dateFin);
            }

            $dureeJours = null;
            $dureeLisible = null;

            if ($dateDebut && $dateFin) {
                $interval = $dateDebut->diff($dateFin);
                $dureeJours = $interval->days;
                $totalMonths = ($interval->y * 12) + $interval->m;

                if (
                    $dateDebut->format('Y-m-d') === $periodStart->format('Y') . '-01-01' &&
                    $dateFin->format('Y-m-d') === $periodStart->format('Y') . '-12-31'
                ) {
                    $totalMonths = 12;
                    $interval->d = 0;
                }

                $dureeLisible = $totalMonths . ' mois';
                if ($interval->d > 0) {
                    $dureeLisible .= ' ' . $interval->d . ' jours';
                }
            }

            $resultats[] = [
                'projet_id' => $projet['id'],
                'libelle_projet' => $projet['name'],
                'annee_fiscale' => $projet['anneeFiscale'],
                'date_debut' => $dateDebut?->format('Y-m-d'),
                'date_fin' => $dateFin?->format('Y-m-d'),
                'duree_jours' => $dureeJours,
                'duree_lisible' => $dureeLisible,
            ];
        }

        return $resultats;
    }

    public function getStatistiquesProjetsByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select([
                'p.id AS projetId',
                'p.name AS nomProjet',
                'g.lastName AS nomGestionnaire',
                'p.dateFin AS dateFin',
                'SUM(CASE WHEN t.isDelete = false THEN 1 ELSE 0 END) AS totalTaches',
                'SUM(CASE WHEN (t.statut IN (:termine) OR t.isArchive = true) AND t.isDelete = false THEN 1 ELSE 0 END) AS nbTachesTerminees',
                'SUM(CASE WHEN t.statut IN (:nonExecute) AND t.isDelete = false THEN 1 ELSE 0 END) AS nbTachesNonExecutees'
            ])
            ->leftJoin('p.taches', 't')
            ->leftJoin('p.gestionnaire', 'g')
            ->leftJoin('p.Programme', 'programme')
            ->where('p.isDelete = false')
            ->andWhere('p.dateDebut <= :fin')
            ->andWhere('p.dateFin >= :debut')
            ->groupBy('p.id')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('termine', ['Terminé', 'Archivée', 'Fait'])
            ->setParameter('nonExecute', ['Pas Commencé', 'En cours', 'Bloqué']);

        if ($anneeFiscale) {
            $qb->andWhere('programme.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $resultats = $qb->getQuery()->getArrayResult();

        foreach ($resultats as &$projet) {
            $total = (int) $projet['totalTaches'];
            $terminees = (int) $projet['nbTachesTerminees'];
            $projet['pourcentage'] = $total > 0 ? round(($terminees * 100) / $total, 2) : 0.0;
        }

        return $resultats;
    }

    public function findProjetsForDashboard(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $qb = $this->createQueryBuilder('p')
            ->select([
                'p.id',
                'p.name',
                'g.lastName AS gestionnaire',
                's.lastName AS superviseur',
                'p.createdAt',
                'p.budgetObjectif',
            ])
            ->leftJoin('p.gestionnaire', 'g')
            ->leftJoin('p.superviseur', 's')
            ->leftJoin('p.Programme', 'pg')
            ->where('p.isDelete = false')
            ->andWhere('p.dateDebut <= :fin')
            ->andWhere('p.dateFin >= :debut')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        return $qb->getQuery()->getArrayResult();
    }

    public function countProjetsByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): int
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->leftJoin('p.Programme', 'pg')
            ->where('p.isDelete = false')
            ->andWhere('pg.id = :programme')
            ->andWhere('p.dateDebut <= :fin')
            ->andWhere('p.dateFin >= :debut')
            ->setParameter('programme', $programmeId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (int) $qb->getQuery()->getSingleScalarResult();
    }


    public function findAllProjetbyType(Request $request): array
    {
        // Récupérer l'année depuis la requête, ou prendre l'année en cours par défaut
        $year = (int) $request->query->get('year', date('Y'));

        // Requête pour récupérer les projets associés au programme "PROGRAMME PRODUCTION"
        $programmeProductionQuery = $this->createQueryBuilder('p')
            ->select('p.id', 'p.name') // Sélectionner uniquement id et name
            ->leftJoin('p.Programme', 'pg') // Jointure avec Programme
            ->andWhere('p.isDelete = :isDelete')
            ->andWhere('p.isActif = :isActif')
            ->andWhere('pg.nomProgramme = :programmeProduction') // Filtrer par nom du programme
            ->setParameter('isDelete', false)
            ->setParameter('isActif', true)
            ->setParameter('programmeProduction', 'PROGRAMME PRODUCTION') // Programme spécifique
            ->andWhere('pg.anneeFiscale = :anneeFiscale') // Filtrage par année fiscale
            ->setParameter('anneeFiscale', $year)
            ->orderBy('p.id', 'ASC'); // Tri des projets

        $programmeProductionItems = $programmeProductionQuery->getQuery()->getResult();

        // Requête pour récupérer les autres projets
        $autresProgrammesQuery = $this->createQueryBuilder('p')
            ->select('p.id', 'p.name') // Sélectionner uniquement id et name
            ->leftJoin('p.Programme', 'pg') // Jointure avec Programme
            ->andWhere('p.isDelete = :isDelete')
            ->andWhere('p.isActif = :isActif')
            ->andWhere('pg.nomProgramme != :programmeProduction') // Exclure "PROGRAMME PRODUCTION"
            ->setParameter('isActif', true)
            ->setParameter('isDelete', false)
            ->setParameter('programmeProduction', 'PROGRAMME PRODUCTION')
            ->andWhere('pg.anneeFiscale = :anneeFiscale') // Filtrage par année fiscale
            ->setParameter('anneeFiscale', $year)
            ->orderBy('p.id', 'ASC'); // Tri des projets

        $autresProgrammesItems = $autresProgrammesQuery->getQuery()->getResult();

        // Fonction pour enlever "PROJET " ou "Projet " du début du nom
        $cleanName = function ($name) {
            return preg_replace('/^PROJET\s+|^Projet\s+/i', '', $name);
        };

        // Appliquer la transformation aux résultats
        foreach ($programmeProductionItems as &$item) {
            $item['name'] = $cleanName($item['name']);
        }
        foreach ($autresProgrammesItems as &$item) {
            $item['name'] = $cleanName($item['name']);
        }

        // Retourner les projets sous forme de tableau
        return [
            'programme_production' => $programmeProductionItems,
            'autres_programmes' => $autresProgrammesItems,
        ];
    }

    public function findByGestionnaires(array $userIds): array
    {
        $annee = (int) date('Y');
        return $this->createQueryBuilder('p')
            ->join('p.gestionnaire', 'g')
            ->leftJoin('p.Programme', 'pg')
            ->where('g.id IN (:userIds)')
            ->andWhere('pg.anneeFiscale = :anneeFiscale')
            ->setParameter('anneeFiscale', $annee)
            ->setParameter('userIds', $userIds)
            ->getQuery()
            ->getResult();
    }
    


    public function findAllTachefordashboard(int $user): array
    {
        $limit = 10;

        $queryBuilder = $this->createQueryBuilder('t')
            ->select('t.nomTache', 't.dateFin', 't.dateDebut', 'p.name AS projet')
            ->innerJoin('t.responsable', 'u')
            ->innerJoin('t.projet', 'p')
            ->andWhere('t.isDelete = false')
            ->andWhere('t.isArchive = false')
            ->andWhere('u.id = :responsable')
            ->andWhere('t.statut NOT IN (:statutsExclus)')
            ->setParameter('responsable', $user)
            ->setParameter('statutsExclus', ['Terminée', 'Fait'])
            ->orderBy('t.dateDebut', 'ASC')
            ->addOrderBy('t.id', 'ASC')
            ->setMaxResults($limit);

        return $queryBuilder->getQuery()->getArrayResult();
    }


    
    //    /**
    //     * @return Projet[] Returns an array of Projet objects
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

    //    public function findOneBySomeField($value): ?Projet
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
