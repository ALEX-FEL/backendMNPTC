<?php

namespace App\Repository\Acct;

use App\Entity\Acct\Engagement;
use App\Repository\Core\UserRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use App\Exception\InvalidArgumentException;
use App\Repository\Acct\CompteRepository;

/**
 * @extends ServiceEntityRepository<Engagement>
 */
class EngagementRepository extends ServiceEntityRepository
{
    private CompteRepository $compteRepository;
    private UserRepository $userRepository;
    public function __construct(ManagerRegistry $registry, CompteRepository $compteRepository, UserRepository $userRepository)
    {

        parent::__construct($registry, Engagement::class);
        $this->compteRepository = $compteRepository;
        $this->userRepository = $userRepository;
    }



    public function findDataByLivrable(int $livrable): ?Engagement
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.livrable', 'l')
            ->addSelect('l')
            ->where('l.id = :livrable')
            ->setParameter('livrable', $livrable)
            ->getQuery()
            ->getOneOrNullResult(); // Puisqu'il y a un seul projet par livrable
    }


    public function countDeleteEngagement(): int
    {
        return $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->where('e.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findengage($idengage): int
    {
        return $this->createQueryBuilder('e')
            ->select('e.mntHt', 'e.dateAchat')
            ->where('e.id = :idengage')
            ->setParameter('idengage', $idengage)
            ->getQuery()
            ->getSingleScalarResult();
    }





    public function findOneEngagementById($idengage): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.id = :idengage')
            ->setParameter('idengage', $idengage)
            ->getQuery()
            ->getResult()
        ;
    }



    // public function findOneEngagementById($idengage): array
    // {
    //     return $this->createQueryBuilder('e')
    //         ->where('e.id = :idengage') // Filter by Engagement ID
    //         ->setParameter('idengage', $idengage) // Bind the ID to the query
    //         ->getQuery()
    //         ->getResult(); // Return result as an array
    // }

    // public function findProgramme($idengage): array
    // {
    //     return $this->createQueryBuilder('e')
    //         ->select('pg.id, pg.nomProgramme') // Select fields you need
    //         ->leftJoin('e.projet', 'p') // Join Engagement with Projet
    //         ->leftJoin('p.Programme', 'pg') // Join Projet with Programme, assuming the relation is called `programme`
    //         ->where('e.id = :idengage') // Filter by Engagement ID
    //         ->setParameter('idengage', $idengage) // Bind the ID to the query
    //         ->getQuery()
    //         ->getArrayResult(); // Return result as an array
    // }


    public function findAllEngagement(): array
    {
        return $this->createQueryBuilder('e')
            ->select('e.id', 'COALESCE(e.libelle, \'N/A\') as libelleEngage') // Utilise 'N/A' si lastName est null
            ->where('e.isDelete = :is_delete') // Filtre sur les utilisateurs non supprimés
            ->setParameter('is_delete', 0)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    /**
     * Récupère les engagements non payés pour une année donnée.
     *
     * Un engagement est considéré comme non payé si la somme des paiements associés
     * est inférieure au montant HT de l'engagement.
     *
     * @param int $year L'année pour laquelle filtrer les engagements (par défaut, l'année en cours).
     * @return array Les engagements non payés, avec leur ID, montant HT, libellé et total des paiements.
     */

    public function findUnpayedEngageReport(Request $request): array
    {
        $year = $request->query->getInt('year', date('Y'));
        $isPay = filter_var($request->query->get('isPay', 'false'), FILTER_VALIDATE_BOOLEAN);

        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        // Requête principale pour récupérer les engagements
        $queryBuilder = $this->createQueryBuilder('e')
            ->select(
                'e.id',
                'COALESCE(e.libelle, \'N/A\') as libelleEngage',
                'e.dateAchat',
                'u.lastName',
                'e.mntHt',
                'COALESCE(SUM(p.montantPaiement), 0) as totalPaiements',
                'e.mntHt - COALESCE(SUM(p.montantPaiement), 0) as totalRestant',
                'j.codeJnal',
                'e.typeEngage'
            )
            ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
            ->leftJoin('e.tier', 'u')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = :is_delete')
            ->andWhere('e.dateAchat BETWEEN :dateDebut AND :dateFin')
            ->andWhere('j.id <> 6')
            ->andWhere('e.typeEngage <> \'Virement\'')
            ->andWhere('e.typeOperation NOT IN (162, 163, 168)')
            ->groupBy('e.id')
            ->setParameter('is_delete', 0)
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin);

        // Si isPay est true, filtre les engagements non totalement payés
        if ($isPay) {
            $queryBuilder->having('e.mntHt > COALESCE(SUM(p.montantPaiement), 0)');
        }


        // Exécution de la requête
        $results = $queryBuilder->getQuery()->getResult();

        // Calcul des sommes des résultats
        $totalMntHt = 0;
        $totalPaiements = 0;
        $totalRestant = 0;

        foreach ($results as &$result) { // <-- Passage par référence avec &
            $totalMntHt += $result['mntHt'];
            $totalPaiements += $result['totalPaiements'];
            $totalRestant += $result['totalRestant'];

            // Formatage de l'ID à 5 chiffres (ex: 00001, 01234)
            $idPadded = str_pad($result['id'], 5, '0', STR_PAD_LEFT);

            // Génération du bon d'engagement
            $result['bonEngagement'] = match ($result['typeEngage']) {
                'Ordinaire' => "BE N°" . $idPadded,
                'Special' => "EX N°" . $idPadded,
                default => "N/A"
            };
        }
        unset($result);



        // Ajoute les totaux au résultat pour pouvoir les retourner
        return [
            'results' => $results,
            'totalMntHt' => $totalMntHt,
            'totalPaiements' => $totalPaiements,
            'totalRestant' => $totalRestant,
        ];
    }



    public function getProgrammationPaiements(): float
{
    $year = date('Y');
    $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
    $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

    $qb = $this->createQueryBuilder('e')
    ->select('COALESCE(SUM(e.mntHt - COALESCE(p.montantPaiement, 0)), 0) as montantRestant')
    ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
    ->leftJoin('e.journal', 'j')
    ->where('e.isDelete = 0')
    ->andWhere('j.id <> 6')
    ->andWhere('e.mntHt > 0')
    ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
    ->andWhere('e.typeEngage <> :virement')
    ->andWhere('e.typeOperation NOT IN (:exclus)')
    ->groupBy('e.id')
    ->having('SUM(e.mntHt) > COALESCE(SUM(p.montantPaiement), 0)') // ✅ remplacer `e.mntHt` par `SUM(e.mntHt)`
    ->setParameter('debut', $dateDebut)
    ->setParameter('fin', $dateFin)
    ->setParameter('virement', 'Virement')
    ->setParameter('exclus', [162, 163, 168]);

    $results = $qb->getQuery()->getResult();

    // Comme tu as un groupBy + having, getSingleScalarResult ne fonctionne plus
    $total = 0;
    foreach ($results as $row) {
        $total += $row['montantRestant'];
    }

    return (float) $total;
}


    public function getCreance(): float
    {
        $year = date('Y');
        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('debut', $dateDebut)
            ->setParameter('fin', $dateFin);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }


    
    public function getMarge(): float
    {
        $year = date('Y');
        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        // On récupère le chiffre d'affaires
        $ca = $this->getCreance();

        // On récupère le coût d'achat correspondant (j.id = 7 ou 8)
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = 0')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->andWhere('j.id IN (:ids)')
            ->setParameter('debut', $dateDebut)
            ->setParameter('fin', $dateFin)
            ->setParameter('ids', [7, 8]);

        $cout = (float) $qb->getQuery()->getSingleScalarResult();

        if ($ca == 0) {
            return 0.0; // Pour éviter la division par zéro
        }

        // Calcul de la marge en pourcentage
        $marge = (($ca - $cout) / $ca) * 100;

        return round($marge, 2); // Retourne la marge avec 2 décimales
    }


public function getChiffreAffaireMensuel(): array
{
    $year = date('Y');
    $currentMonth = (int)date('n');
    $results = [];
    $cumul = 0;

    $moisLettres = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars',
        4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
        7 => 'Juillet', 8 => 'Août', 9 => 'Septembre',
        10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
    ];

    $objectif = 1200000000;

    for ($month = 1; $month <= $currentMonth; $month++) {
        $start = new \DateTimeImmutable("$year-$month-01");
        $end = $start->modify('last day of this month')->setTime(23, 59, 59);

        $caMensuel = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('e.dateAchat BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getSingleScalarResult();

        $cumul += (float) $caMensuel;

        $results[] = [
            'mois' => $moisLettres[$month],
            'ca' => (float) $caMensuel,
            'cumul' => $cumul,
            'objectif' => $objectif
        ];
    }

    return $results;
}




    public function findVirementReport(Request $request): array
    {
        $year = $request->query->getInt('year', date('Y'));

        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        // Requête principale pour récupérer les engagements
        $queryBuilder = $this->createQueryBuilder('e')
            ->select(
                'e.id',
                'COALESCE(e.libelle, \'N/A\') as libelleEngage',
                'e.dateAchat',
                'e.mntHt',
                'COALESCE(SUM(p.montantPaiement), 0) as totalPaiements',
                'e.mntHt - COALESCE(SUM(p.montantPaiement), 0) as totalRestant'
            )
            ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0 AND p.type = :depenseType')
            ->where('e.isDelete = :is_delete')
            ->andWhere('e.dateAchat BETWEEN :dateDebut AND :dateFin')
            ->andWhere('e.typeEngage = :typeEngage')
            ->groupBy('e.id')
            ->setParameter('is_delete', 0)
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->setParameter('typeEngage', 'Virement')
            ->setParameter('depenseType', 'Dépense');

        // Exécution de la requête
        $results = $queryBuilder->getQuery()->getResult();

        // Calcul des sommes optimisées
        $totalMntHt = array_sum(array_column($results, 'mntHt'));
        $totalPaiements = array_sum(array_column($results, 'totalPaiements'));
        $totalRestant = array_sum(array_column($results, 'totalRestant'));

        return [
            'results' => $results,
            'totalMntHt' => $totalMntHt,
            'totalPaiements' => $totalPaiements,
            'totalRestant' => $totalRestant,
        ];
    }



    public function findUnpayedEngagement(int $year = null): array
    {
        if ($year === null) {
            $year = (int) date('Y');
        }
        $yearpass = $year - 1;

        // Définition des bornes de l'année
        $dateDebut = new \DateTimeImmutable("$yearpass-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        $results = $this->createQueryBuilder('e')
            ->select(
                'e.id',
                'e.mntHt',
                'COALESCE(e.libelle, \'N/A\') as libelleEngage',
                'COALESCE(SUM(p.montantPaiement), 0) as totalPaiements',
                'e.typeEngage'
            )
            ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
            ->leftJoin('e.typeOperation', 't') // Ajout du join pour typeOperation
            ->where('e.isDelete = :is_delete')
            ->andWhere('e.dateAchat BETWEEN :dateDebut AND :dateFin')
            ->groupBy('e.id, t.id') // Ajout de t.NumCpt dans le GROUP BY
            ->having(
                "(
                (e.typeEngage = 'Virement' AND 2 * e.mntHt > COALESCE(SUM(p.montantPaiement), 0))
                OR (e.typeEngage <> 'Virement' AND e.mntHt > COALESCE(SUM(p.montantPaiement), 0))
                OR (t.id IN (162, 163, 168) AND 2 * e.mntHt > COALESCE(SUM(p.montantPaiement), 0))
            )"
            )
            ->setParameter('is_delete', 0)
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->getQuery()
            ->getResult();

        // Traiter les résultats et ajouter le bon d'engagement
        foreach ($results as &$result) {
            $idPadded = str_pad($result['id'], 5, '0', STR_PAD_LEFT); // ID formaté sur 5 chiffres

            // Génération du bon d'engagement
            $result['bonEngagement'] = match ($result['typeEngage']) {
                'Ordinaire' => "BE N°" . $idPadded,
                'Special' => "EX N°" . $idPadded,
                'Virement' => "VIE N°" . $idPadded,
                default => "N/A"
            };
        }

        return $results;
    }






    // public function findUnpayedEngagement(int $year = null): array
    // {
    //     if ($year === null) {
    //         $year = (int) date('Y');
    //     }

    //     // Définition des bornes de l'année
    //     $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
    //     $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

    //     return $this->createQueryBuilder('e')
    //         ->select(
    //             'e.id',
    //             'e.mntHt',
    //             'COALESCE(e.libelle, \'N/A\') as libelleEngage',
    //             'COALESCE(SUM(p.montantPaiement), 0) as totalPaiements'
    //         )
    //         ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
    //         ->where('e.isDelete = :is_delete')
    //         ->andWhere('e.dateAchat BETWEEN :dateDebut AND :dateFin') // 
    //         ->groupBy('e.id')
    //         ->having('e.mntHt > COALESCE(SUM(p.montantPaiement), 0)')
    //         ->setParameter('is_delete', 0)
    //         ->setParameter('dateDebut', $dateDebut)
    //         ->setParameter('dateFin', $dateFin)
    //         ->getQuery()
    //         ->getResult();
    // }


    public function findMontant($engage): int
    {
        // Récupérer le montant et le type d'engagement
        $result = $this->createQueryBuilder('e')
            ->select('e.mntHt', 'e.typeEngage')
            ->where('e.isDelete = :is_delete') // Filtrer les engagements non supprimés
            ->andWhere('e.id = :engage') // Filtrer par l'ID de l'engagement
            ->setParameter('is_delete', 0) // Paramètre pour 'is_delete' (non supprimé)
            ->setParameter('engage', $engage) // Paramètre pour l'ID de l'engagement
            ->getQuery()
            ->getOneOrNullResult(); // Utiliser getOneOrNullResult pour récupérer un seul résultat

        // Si un résultat est trouvé
        if ($result) {
            $montant = (int) $result['mntHt'];
            return ($result['typeEngage'] === 'Virement') ? $montant * 2 : $montant;
        }

        // Retourner 0 si aucun résultat n'est trouvé
        return 0;
    }


    public function findDate($engage): ?string
    {
        $result = $this->createQueryBuilder('e')
            ->select('e.dateAchat')
            ->where('e.isDelete = :is_delete') // Filtrer les engagements non supprimés
            ->andWhere('e.id = :engage') // Filtrer par l'ID de l'engagement
            ->setParameter('is_delete', 0)
            ->setParameter('engage', $engage)
            ->getQuery()
            ->getOneOrNullResult();

        // Vérifier si un résultat est trouvé et traiter la dateAchat
        if ($result && $result['dateAchat']) {
            // Si dateAchat est déjà un objet DateTime, il n'est pas nécessaire de le créer à nouveau
            $date = $result['dateAchat'] instanceof \DateTime ? $result['dateAchat'] : new \DateTime($result['dateAchat']);
            return $date->format(DATE_ATOM);
        }

        return null;
    }




    public function findAllVirement(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date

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

        $queryBuilder = $this->createQueryBuilder('e')
            ->select(
                'e'
            )
            ->andWhere('e.typeEngage = :typeEngage')
            ->setParameter('typeEngage', "Virement");

        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("e.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('e.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('e.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('e.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('e.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }

        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('e.dateAchat BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('e.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('e.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        //$totalItems = (clone $queryBuilder)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();
        // Clonage du QueryBuilder principal pour conserver les mêmes conditions

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        // $totalItems = (clone $queryBuilder)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();
        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('e.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('e.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // Récupération des comptes liés aux achats si applicable
        $caisse = $this->compteRepository->findCaisse();
        // return $data;
        return [
            'achats' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
            'caisses' => $caisse,
        ];
    }



    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $journal = (string) $request->query->get('journal', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date
        $isSpecial = $request->query->get('is_special', 'false');
        $isRecouvrement = $request->query->get('is_recouvrement', 'false');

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

        $queryBuilder = $this->createQueryBuilder('e')
            ->select(
                'e',
                'COALESCE(j.codeJnal, 0) as codeJnal',
                'COALESCE(u.lastName, 0) as lastName',
                'COALESCE(SUM(CASE WHEN p.isDelete = :paie_is_delete THEN p.montantPaiement ELSE 0 END), 0) as TotalPaiement'
            )
            ->leftJoin('e.tier', 'u') // Inclut tous les utilisateurs
            ->leftJoin('e.journal', 'j') // Jointure avec la table des journaux
            ->leftJoin('e.paiements', 'p') // Jointure avec la table des paiements
            ->setParameter('paie_is_delete', false) // Filtre sur les paiements non supprimés
            ->groupBy('e.id');

        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("e.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('e.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('e.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('e.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('e.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }

        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('e.dateAchat BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('e.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('e.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }
        // Filtrage par isDelete
        if ($isSpecial == 'true') {
            $queryBuilder->andWhere('e.typeEngage = :typeEngage')
                ->setParameter('typeEngage', "Special");
        } elseif ($isDelete == 'false') {
            $queryBuilder->andWhere('e.typeEngage = :typeEngage')
                ->setParameter('typeEngage', "Ordinaire");
        }


        // Filtrage par isRecouvrement
        if ($isRecouvrement == 'false') {
            $queryBuilder->andWhere('e.isRecouvrement = :isRecouvrement')
                ->setParameter('isRecouvrement', false);
        } elseif ($isRecouvrement == 'true') {
            $queryBuilder->andWhere('e.isRecouvrement = :isRecouvrement')
                ->setParameter('isRecouvrement', true);
        }



        if ($journal) {
            $queryBuilder->andWhere('j.codeJnal = :journal')
                ->setParameter('journal', $journal);
        }

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        //$totalItems = (clone $queryBuilder)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();
        // Clonage du QueryBuilder principal pour conserver les mêmes conditions

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        // $totalItems = (clone $queryBuilder)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();
        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('e.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('e.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;
        // Vérification si 'journal' est défini avant de l'utiliser
        $classeId = null;
        if (isset($journal)) {
            $classeId = match ($journal) {
                'JACHAT' => 6,
                'JVENTE' => 7,
                'JDIVERS' => 2,
                default => null,
            };
        }

        $classeId = null;
        if (isset($journal)) {
            $classeId = match ($journal) {
                'JACHAT' => 6,
                'JVENTE' => 7,
                'JDIVERS' => 2,
                default => null,
            };
        }

        // Récupération des comptes liés aux achats si applicable
        $achatCompte = $this->compteRepository->findAchat($classeId);
        $user = $this->userRepository->finduserbytype($classeId);
        // return $data;
        return [
            'achats' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
            'typeOperation' => $achatCompte,
            'Tier' => $user,
        ];
    }



    

    public function findTauxCout(): array
    {
        $year = (int) date('Y');
        $ca = $this->getCreance() ?: 1; // éviter division par 0
    
        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");
    
        // === RCR ===
        $qb = $this->createQueryBuilder('e');
        $qb->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pg.nomProgramme = :nomProgramme')
            ->andWhere('pg.anneeFiscale = :annee');
        $qb->setParameter('is_delete', 0);
        $qb->setParameter('nomProgramme', 'PROGRAMME PRODUCTION');
        $qb->setParameter('annee', $year);
        $RCR = (int) $qb->getQuery()->getSingleScalarResult();
    
        // === RCREC ===
        $qb = $this->createQueryBuilder('e');
        $qb->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->leftJoin('e.paiements', 'pa', 'WITH', 'pa.isDelete = 0')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pg.anneeFiscale = :annee')
            ->andWhere('pa.datePaiement BETWEEN :dateDebut AND :dateFin');
        $qb->setParameter('is_delete', 0);
        $qb->setParameter('annee', $year);
        $qb->setParameter('dateDebut', $dateDebut);
        $qb->setParameter('dateFin', $dateFin);
        $RCREC = (int) $qb->getQuery()->getSingleScalarResult();
    
        // === RCF ===
        $expr = $this->getEntityManager()->getExpressionBuilder();
        $qb = $this->createQueryBuilder('e');
        $qb->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->leftJoin('e.paiements', 'pa', 'WITH', 'pa.isDelete = 0')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pg.anneeFiscale = :annee')
            ->andWhere('pa.datePaiement BETWEEN :dateDebut AND :dateFin')
            ->andWhere(
                $expr->orX(
                    $expr->eq('pg.nomProgramme', ':nom1'),
                    $expr->eq('pg.nomProgramme', ':nom2')
                )
            );
        $qb->setParameter('is_delete', 0);
        $qb->setParameter('annee', $year);
        $qb->setParameter('dateDebut', $dateDebut);
        $qb->setParameter('dateFin', $dateFin);
        $qb->setParameter('nom1', 'PROGRAMME FONCTIONNEMENT');
        $qb->setParameter('nom2', 'PROGRAMME INVESTISSEMENT');
        $RCF = (int) $qb->getQuery()->getSingleScalarResult();
    
        // === RCSOU ===
        $qb = $this->createQueryBuilder('e');
        $qb->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('e.isDelete = :is_delete')
            ->andWhere('p.name LIKE :name')
            ->andWhere('pg.anneeFiscale = :annee');
        $qb->setParameter('is_delete', 0);
        $qb->setParameter('name', 'PROJET SOUMISSION%');
        $qb->setParameter('annee', $year);
        $RCSOU = (int) $qb->getQuery()->getSingleScalarResult();
    
        // === Calculs ===
        $margeRCR = round(($RCR / $ca) * 100, 2);
        $margeRCREC = round(($RCREC / $ca) * 100, 2);
        $margeRCF = round(($RCF / $ca) * 100, 2);
        $margeRCSOU = round(($RCSOU / $ca) * 100, 2);
    
        return [
            'Ratio Coût de Realisation' => $margeRCR,
            'Ratio Coût de Recouvrement' => $margeRCREC,
            'Ratio Coût de Fonctionement ' => $margeRCF,
            'Ratio Coût de Soumission' => $margeRCSOU,
        ];
    }
    
    

    public function getTotalMntTtcByProjectAndPeriod(int $projectId, \DateTime $startDate, \DateTime $endDate): int
    {
        return $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntTtc), 0)')
            ->where('e.projet = :project')
            ->andWhere('e.dateAchat BETWEEN :startDate AND :endDate')
            ->andWhere('e.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('startDate', $startDate)
            ->setParameter('endDate', $endDate)
            ->getQuery()
            ->getSingleScalarResult();
    }









    
    public function getProgrammationPaiementsByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt - COALESCE(p.montantPaiement, 0)), 0) as montantRestant')
            ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
            ->leftJoin('e.journal', 'j')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('j.id <> 6')
            ->andWhere('e.mntHt > 0')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->andWhere('e.typeEngage <> :virement')
            ->andWhere('e.typeOperation NOT IN (:exclus)')
            ->groupBy('e.id')
            ->having('SUM(e.mntHt) > COALESCE(SUM(p.montantPaiement), 0)')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('virement', 'Virement')
            ->setParameter('exclus', [162, 163, 168]);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $results = $qb->getQuery()->getResult();
        $total = 0;
        foreach ($results as $row) {
            $total += $row['montantRestant'];
        }

        return (float) $total;
    }

    public function getCreanceByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getMargeByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): float
    {
        $ca = $this->getCreanceByPeriod($periodStart, $periodEnd, $anneeFiscale);

        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->andWhere('j.id IN (:ids)')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('ids', [7, 8]);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $cout = (float) $qb->getQuery()->getSingleScalarResult();

        if ($ca == 0) {
            return 0.0;
        }

        return round((($ca - $cout) / $ca) * 100, 2);
    }

    public function getChiffreAffaireMensuelByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $results = [];
        $cumul = 0;
        $objectif = 1200000000;

        $moisLettres = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars',
            4 => 'Avril', 5 => 'Mai', 6 => 'Juin',
            7 => 'Juillet', 8 => 'Août', 9 => 'Septembre',
            10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre',
        ];

        $startYear = (int) $periodStart->format('Y');
        $endYear = (int) $periodEnd->format('Y');
        $startMonth = (int) $periodStart->format('n');
        $endMonth = (int) $periodEnd->format('n');

        for ($year = $startYear; $year <= $endYear; $year++) {
            $start = ($year === $startYear) ? $startMonth : 1;
            $end = ($year === $endYear) ? $endMonth : 12;

            for ($month = $start; $month <= $end; $month++) {
                $monthStart = new \DateTimeImmutable("$year-$month-01");
                $monthEnd = $monthStart->modify('last day of this month')->setTime(23, 59, 59);

                // Ajuster les dates pour respecter periodStart et periodEnd
                if ($monthStart < $periodStart) {
                    $monthStart = $periodStart;
                }
                if ($monthEnd > $periodEnd) {
                    $monthEnd = $periodEnd;
                }

                $qb = $this->createQueryBuilder('e')
                    ->select('COALESCE(SUM(e.mntHt), 0)')
                    ->leftJoin('e.journal', 'j')
                    ->leftJoin('e.projet', 'pr')
                    ->leftJoin('pr.Programme', 'pg')
                    ->where('e.isDelete = 0')
                    ->andWhere('j.id = 6')
                    ->andWhere('e.dateAchat BETWEEN :start AND :end')
                    ->setParameter('start', $monthStart)
                    ->setParameter('end', $monthEnd);

                if ($anneeFiscale) {
                    $qb->andWhere('pg.anneeFiscale = :annee')
                        ->setParameter('annee', $anneeFiscale);
                }

                $caMensuel = (float) $qb->getQuery()->getSingleScalarResult();
                $cumul += $caMensuel;

                $results[] = [
                    'mois' => $moisLettres[$month],
                    'ca' => $caMensuel,
                    'cumul' => $cumul,
                    'objectif' => $objectif,
                ];
            }
        }

        return $results;
    }

    public function getCumulChiffreAffaireByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): float
    {
        $cumul = 0;

        $startYear = (int) $periodStart->format('Y');
        $endYear = (int) $periodEnd->format('Y');
        $startMonth = (int) $periodStart->format('n');
        $endMonth = (int) $periodEnd->format('n');

        for ($year = $startYear; $year <= $endYear; $year++) {
            $start = ($year === $startYear) ? $startMonth : 1;
            $end = ($year === $endYear) ? $endMonth : 12;

            for ($month = $start; $month <= $end; $month++) {
                $monthStart = new \DateTimeImmutable("$year-$month-01");
                $monthEnd = $monthStart->modify('last day of this month')->setTime(23, 59, 59);

                if ($monthStart < $periodStart) {
                    $monthStart = $periodStart;
                }
                if ($monthEnd > $periodEnd) {
                    $monthEnd = $periodEnd;
                }

                $qb = $this->createQueryBuilder('e')
                    ->select('COALESCE(SUM(e.mntHt), 0)')
                    ->leftJoin('e.journal', 'j')
                    ->leftJoin('e.projet', 'pr')
                    ->leftJoin('pr.Programme', 'pg')
                    ->where('e.isDelete = 0')
                    ->andWhere('j.id = 6')
                    ->andWhere('e.dateAchat BETWEEN :start AND :end')
                    ->setParameter('start', $monthStart)
                    ->setParameter('end', $monthEnd);

                if ($anneeFiscale) {
                    $qb->andWhere('pg.anneeFiscale = :annee')
                        ->setParameter('annee', $anneeFiscale);
                }

                $caMensuel = (float) $qb->getQuery()->getSingleScalarResult();
                $cumul += $caMensuel;
            }
        }

        return $cumul;
    }

    public function getCreanceByProjet(int $projetId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('e.projet = :projet')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('projet', $projetId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getCreanceProduction(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, int $annee): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('pg.anneeFiscale = :annee')
            ->andWhere('pg.nomProgramme = :nomProgramme')
            ->andWhere('e.dateAchat BETWEEN :start AND :end')
            ->setParameter('start', $periodStart)
            ->setParameter('end', $periodEnd)
            ->setParameter('annee', $annee)
            ->setParameter('nomProgramme', 'PROGRAMME PRODUCTION');

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getCreanceByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.journal', 'j')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('j.id = 6')
            ->andWhere('pg.id = :programme')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('programme', $programmeId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getTotalMntTtcByProjet(int $projetId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntTtc), 0)')
            ->leftJoin('e.journal', 'j')
            ->where('e.isDelete = 0')
            ->andWhere('j.id <> 6')
            ->andWhere('e.projet = :projet')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('projet', $projetId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getTotalMntTtcByProgramme(int $programmeId, \DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntTtc), 0)')
            ->leftJoin('e.projet', 'pr')
            ->leftJoin('pr.Programme', 'pg')
            ->where('e.isDelete = 0')
            ->andWhere('pg.id = :programme')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('programme', $programmeId)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function getTotalMntTtcfordashbord(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd): float
    {
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntTtc), 0)')
            ->where('e.isDelete = 0')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        return (float) $qb->getQuery()->getSingleScalarResult();
    }

    public function findTauxCoutByPeriod(\DateTimeInterface $periodStart, \DateTimeInterface $periodEnd, ?int $anneeFiscale = null): array
    {
        $ca = $this->getCreanceByPeriod($periodStart, $periodEnd, $anneeFiscale) ?: 1;

        // RCR
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pg.nomProgramme = :nomProgramme')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('is_delete', 0)
            ->setParameter('nomProgramme', 'PROGRAMME PRODUCTION')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $RCR = (int) $qb->getQuery()->getSingleScalarResult();

        // RCREC
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->leftJoin('e.paiements', 'pa', 'WITH', 'pa.isDelete = 0')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pa.datePaiement BETWEEN :debut AND :fin')
            ->setParameter('is_delete', 0)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $RCREC = (int) $qb->getQuery()->getSingleScalarResult();

        // RCF
        $expr = $this->getEntityManager()->getExpressionBuilder();
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->leftJoin('e.paiements', 'pa', 'WITH', 'pa.isDelete = 0')
            ->where('e.isDelete = :is_delete')
            ->andWhere('pa.datePaiement BETWEEN :debut AND :fin')
            ->andWhere(
                $expr->orX(
                    $expr->eq('pg.nomProgramme', ':nom1'),
                    $expr->eq('pg.nomProgramme', ':nom2')
                )
            )
            ->setParameter('is_delete', 0)
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd)
            ->setParameter('nom1', 'PROGRAMME FONCTIONNEMENT')
            ->setParameter('nom2', 'PROGRAMME INVESTISSEMENT');

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $RCF = (int) $qb->getQuery()->getSingleScalarResult();

        // RCSOU
        $qb = $this->createQueryBuilder('e')
            ->select('COALESCE(SUM(e.mntHt), 0)')
            ->leftJoin('e.projet', 'p')
            ->leftJoin('p.Programme', 'pg')
            ->where('e.isDelete = :is_delete')
            ->andWhere('p.name LIKE :name')
            ->andWhere('e.dateAchat BETWEEN :debut AND :fin')
            ->setParameter('is_delete', 0)
            ->setParameter('name', 'PROJET SOUMISSION%')
            ->setParameter('debut', $periodStart)
            ->setParameter('fin', $periodEnd);

        if ($anneeFiscale) {
            $qb->andWhere('pg.anneeFiscale = :annee')
                ->setParameter('annee', $anneeFiscale);
        }

        $RCSOU = (int) $qb->getQuery()->getSingleScalarResult();

        // Calculs
        return [
            'Ratio Coût de Realisation' => round(($RCR / $ca) * 100, 2),
            'Ratio Coût de Recouvrement' => round(($RCREC / $ca) * 100, 2),
            'Ratio Coût de Fonctionement' => round(($RCF / $ca) * 100, 2),
            'Ratio Coût de Soumission' => round(($RCSOU / $ca) * 100, 2),
        ];
    }


    //    /**
    //     * @return Engagement[] Returns an array of Engagement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Engagement
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
