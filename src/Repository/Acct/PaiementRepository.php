<?php

namespace App\Repository\Acct;

use App\Entity\Acct\Engagement;
use App\Entity\Acct\Paiement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use App\Exception\InvalidArgumentException;

/**
 * @extends ServiceEntityRepository<Paiement>
 */
class PaiementRepository extends ServiceEntityRepository
{
    private SoldeIniRepository $soldeIniRepository;
    public function __construct(ManagerRegistry $registry, SoldeIniRepository $soldeIniRepository)
    {

        parent::__construct($registry, Paiement::class);
        $this->soldeIniRepository = $soldeIniRepository;
    }

    public function countDeletePaiement(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findSumPaiement($engage): int
    {
        // Création de la requête
        $query = $this->createQueryBuilder('p')
            ->select('COALESCE(SUM(p.montantPaiement), 0) as totalPaie') // Utilisation de COALESCE pour éviter NULL
            ->leftJoin('p.engagement', 'e') // Jointure avec la table engagement
            ->where('p.isDelete = :is_delete') // Filtrage des paiements non supprimés
            ->andWhere('e.id = :engage') // Filtrage par l'ID de l'engagement
            ->setParameter('is_delete', 0) // Paramètre pour filtrer les paiements non supprimés
            ->setParameter('engage', $engage) // Paramètre pour filtrer par engagement
            ->getQuery();

        try {
            // Récupérer le total des paiements (en entier)
            $totalPaiement = (int) $query->getSingleScalarResult();
        } catch (\Exception $e) {
            // Gérer l'exception si la requête échoue
            $totalPaiement = 0; // Retourner 0 en cas d'erreur
        }

        // Retourner la somme des paiements
        return $totalPaiement;
    }


    // public function findOldSoldeInni(?string $journal, int $mois, int $year): array
    // {
    //     // Récupération de tous les journaux de type "Trésorerie"
    //     $journalsQuery = $this->createQueryBuilder('p')
    //         ->select('DISTINCT j.codeJnal')
    //         ->leftJoin('p.journal', 'j')
    //         ->where('j.type = :tresorerie')
    //         ->setParameter('tresorerie', 'Trésorerie');

    //     if ($journal) {
    //         $journalsQuery->andWhere('j.codeJnal = :journal')
    //             ->setParameter('journal', $journal);
    //     }

    //     $journals = array_column($journalsQuery->getQuery()->getResult(), 'codeJnal');

    //     // Définition de la plage de dates pour tous les mois précédents
    //     $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00"); // Début de l'année
    //     $dateFin = (new \DateTimeImmutable("$year-$mois-01 00:00:00"))->modify('-1 day')->setTime(23, 59, 59);

    //     // Récupération des recettes et dépenses cumulées jusqu'au mois précédent
    //     $qb = $this->createQueryBuilder('p')
    //         ->select(
    //             'j.codeJnal',
    //             'SUM(CASE WHEN p.type = :depense THEN p.montantPaiement ELSE 0 END) AS totalDepense',
    //             'SUM(CASE WHEN p.type = :recette THEN p.montantPaiement ELSE 0 END) AS totalRecette'
    //         )
    //         ->leftJoin('p.journal', 'j')
    //         ->where('p.isDelete = :is_delete')
    //         ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
    //         ->groupBy('j.codeJnal')
    //         ->setParameter('is_delete', 0)
    //         ->setParameter('depense', 'Dépense')
    //         ->setParameter('recette', 'Recette')
    //         ->setParameter('dateDebut', $dateDebut)
    //         ->setParameter('dateFin', $dateFin);

    //     if ($journal) {
    //         $qb->andWhere('j.codeJnal = :journal')
    //             ->setParameter('journal', $journal);
    //     }

    //     $results = $qb->getQuery()->getResult();
    //     $dataByJournal = [];

    //     foreach ($results as $row) {
    //         $dataByJournal[$row['codeJnal']] = [
    //             'totalDepense' => $row['totalDepense'] ?? 0,
    //             'totalRecette' => $row['totalRecette'] ?? 0,
    //         ];
    //     }

    //     // Récupération des soldes initiaux
    //     $soldeIniQuery = $this->createQueryBuilder('p')
    //         ->select('j.codeJnal', 's.initialCredit')
    //         ->leftJoin('p.journal', 'j')
    //         ->leftJoin('j.soldeInis', 's', 'WITH', 's.isDelete = 0')
    //         ->where('p.isDelete = :is_delete')
    //         ->andWhere('s.annee = :annee')
    //         ->andWhere('j.type = :tresorerie')
    //         ->groupBy('j.codeJnal')
    //         ->setParameter('is_delete', 0)
    //         ->setParameter('annee', $year)
    //         ->setParameter('tresorerie', 'Trésorerie');

    //     if ($journal) {
    //         $soldeIniQuery->andWhere('j.codeJnal = :journal')
    //             ->setParameter('journal', $journal);
    //     }

    //     $soldeInis = $soldeIniQuery->getQuery()->getResult();
    //     $soldeByJournal = [];

    //     foreach ($soldeInis as $solde) {
    //         $soldeByJournal[$solde['codeJnal']] = $solde['initialCredit'] ?? 0;
    //     }

    //     // Construction du résultat final pour chaque journal
    //     $soldeData = [];

    //     foreach ($journals as $codeJnal) {
    //         $depense = $dataByJournal[$codeJnal]['totalDepense'] ?? 0;
    //         $recette = $dataByJournal[$codeJnal]['totalRecette'] ?? 0;
    //         $soldeInitial = $soldeByJournal[$codeJnal] ?? 0;

    //         $solde = $recette + $soldeInitial - $depense;

    //         $soldeData[$codeJnal] = [
    //             'depense' => $depense,
    //             'recette' => $recette,
    //             'soldeInitial' => $soldeInitial,
    //             'solde' => $solde,
    //         ];
    //     }

    //     return $soldeData;
    // }


    public function findOldSoldeInni(?string $journal, int $mois, int $year): int
    {
        // Récupération de tous les journaux de type "Trésorerie"
        $journalsQuery = $this->createQueryBuilder('p')
            ->select('DISTINCT j.codeJnal')
            ->leftJoin('p.journal', 'j')
            ->where('j.type = :tresorerie')
            ->setParameter('tresorerie', 'Trésorerie');

        if ($journal) {
            $journalsQuery->andWhere('j.codeJnal = :journal')
                ->setParameter('journal', $journal);
        }

        $journals = array_column($journalsQuery->getQuery()->getResult(), 'codeJnal');

        // Si aucun résultat trouvé et un journal a été fourni, on retourne [$journal]
        if (empty($journals) && $journal) {
            $journals = [$journal];
        }

        // Définition de la plage de dates pour tous les mois précédents
        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = (new \DateTimeImmutable("$year-$mois-01 00:00:00"))->modify('-1 day')->setTime(23, 59, 59);

        // Récupération des recettes et dépenses cumulées jusqu'au mois précédent
        $qb = $this->createQueryBuilder('p')
            ->select(
                'j.codeJnal',
                'SUM(CASE WHEN p.type = :depense THEN p.montantPaiement ELSE 0 END) AS totalDepense',
                'SUM(CASE WHEN p.type = :recette THEN p.montantPaiement ELSE 0 END) AS totalRecette'
            )
            ->leftJoin('p.journal', 'j')
            ->where('p.isDelete = :is_delete')
            ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
            ->groupBy('j.codeJnal')
            ->setParameter('is_delete', 0)
            ->setParameter('depense', 'Dépense')
            ->setParameter('recette', 'Recette')
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin);

        if ($journal) {
            $qb->andWhere('j.codeJnal = :journal')
                ->setParameter('journal', $journal);
        }

        $results = $qb->getQuery()->getResult();
        $dataByJournal = [];

        foreach ($results as $row) {
            $dataByJournal[$row['codeJnal']] = [
                'totalDepense' => $row['totalDepense'] ?? 0,
                'totalRecette' => $row['totalRecette'] ?? 0,
            ];
        }

        $entityManager = $this->getEntityManager();

        $soldeIniQuery = $entityManager->createQueryBuilder()
            ->select('j.codeJnal, COALESCE(s.initialCredit, 0) as initialCredit')
            ->from('App\Entity\Acct\Journal', 'j') // On part bien de Journal
            ->leftJoin('j.soldeInis', 's', 'WITH', 's.isDelete = 0')
            ->where('j.type = :tresorerie')
            ->andWhere('s.annee = :annee')
            ->groupBy('j.codeJnal')
            ->setParameter('annee', $year)
            ->setParameter('tresorerie', 'Trésorerie');

        if ($journal) {
            $soldeIniQuery->andWhere('j.codeJnal = :journal')
                ->setParameter('journal', $journal);
        }

        $soldeInis = $soldeIniQuery->getQuery()->getResult();
        $soldeByJournal = [];

        foreach ($soldeInis as $solde) {
            $soldeByJournal[$solde['codeJnal']] = $solde['initialCredit'];
        }


        // Initialisation du solde final
        $soldeFinal = 0;

        // Construction du résultat final pour chaque journal
        foreach ($journals as $codeJnal) {
            $depense = $dataByJournal[$codeJnal]['totalDepense'] ?? 0;
            $recette = $dataByJournal[$codeJnal]['totalRecette'] ?? 0;
            $soldeInitial = $soldeByJournal[$codeJnal] ?? 0;

            // Calcul du solde : Solde initial + Recette - Dépense
            $soldeFinal += $soldeInitial + $recette - $depense;
        }

        return $soldeFinal;
    }





    public function findTresoReport(Request $request): array
    {
        $year = $request->query->getInt('year', date('Y'));
        $mois = $request->query->getInt('mois', date('m'));

        // Gestion de la plage de dates en fonction de l'année et du mois
        $dateDebut = new \DateTimeImmutable("$year-$mois-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-$mois-" . date('t', strtotime("$year-$mois-01")) . " 23:59:59");

        // Récupérer tous les journaux distincts
        $journaux = $this->createQueryBuilder('p')
            ->select('DISTINCT j.codeJnal') // Sélectionner uniquement les journaux distincts
            ->leftJoin('p.journal', 'j')
            ->where('p.isDelete = :is_delete')
            ->setParameter('is_delete', 0)
            ->getQuery()
            ->getResult();

        $finalResults = [];

        // Initialisation des variables pour le résumé par journal
        $totalDepense = 0;
        $totalRecette = 0;
        $totalGlobalEntree = 0;
        $totalGlobalSortie = 0;
        $totalGlobalSoldePrecedent = 0;
        $totalGlobalSoldeFinal = 0;
        // Boucler sur chaque journal pour récupérer les paiements et calculer les soldes
        foreach ($journaux as $journal) {
            $journalCode = $journal['codeJnal'];

            // Récupérer le solde initial pour ce journal (distinct pour chaque journal)
            $soldeIni = $this->soldeIniRepository->findAllSoldeIniByYear($year, $journalCode);
            $sole = $this->findOldSoldeInni($journalCode, $mois, $year);
            $soldeCumul = 0;

            // Si un solde initial existe pour le journal, l'utiliser
        if (!empty($soldeIni)) {
            $soldeCumul = (float) $soldeIni[0]['initialCredit']; // Prendre l'initialCredit du solde initial
        }

        // Si c'est janvier, le solde initial sera celui de la base de données
        if ($mois == 1 && !empty($soldeIni)) {
            $soldeCumul = (float) $soldeIni[0]['initialCredit']; // Solde initial en janvier
        } else {
            // Pour les autres mois, on additionne les soldes des mois précédents
            $soldeCumul = $sole;
        }

            // Récupérer le solde du mois précédent
            $soldePrecedent = 0;
            if ($mois > 1) {
                $soldePrecedent = $this->calculatePreviousMonthsBalance($year, $mois - 1, $journalCode);
            }

            // Requête pour récupérer toutes les entrées et sorties pour ce journal
            $queryBuilder = $this->createQueryBuilder('p')
                ->select(
                    'p.montantPaiement',
                    'p.type'
                )
                ->leftJoin('p.journal', 'j')
                ->where('p.isDelete = :is_delete')
                ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
                ->andWhere('j.codeJnal = :journal')
                ->setParameter('is_delete', 0)
                ->setParameter('dateDebut', $dateDebut)
                ->setParameter('dateFin', $dateFin)
                ->setParameter('journal', $journalCode);

            $results = $queryBuilder->getQuery()->getResult();
$totalDepense = 0;
$totalRecette = 0;

            // Calcul des sommes des entrées et sorties pour ce journal
            foreach ($results as $result) {
                $montant = is_numeric($result['montantPaiement']) ? (float) $result['montantPaiement'] : 0;

                if ($result['type'] === 'Dépense') {
                    $totalDepense += $montant;
                    $soldeCumul -= $montant; // Déduire la dépense
                } elseif ($result['type'] === 'Recette') {
                    $totalRecette += $montant;
                    $soldeCumul += $montant; // Ajouter la recette
                }
            }

            // Si aucun paiement, afficher tout à 0 (ce qui permet d'afficher le solde sans paiement)
            if (empty($results)) {
                $totalDepense = 0;
                $totalRecette = 0;
            }

            $soldePrecedent = $soldeCumul - $totalRecette + $totalDepense;

            // Ajouter les résultats pour ce journal dans le tableau final
            $finalResults[] = [
                'journal' => $journalCode,
                'soldePrecedent' => $soldePrecedent,  // Solde du mois précédent
                'totalEntree' => $totalRecette,  // Somme des entrées (Recettes)
                'totalSortie' => $totalDepense,  // Somme des sorties (Dépenses)
                'soldeFinal' => $soldeCumul,    // Solde final
            ];
            $totalGlobalEntree += $totalRecette;
            $totalGlobalSortie += $totalDepense;
            $totalGlobalSoldePrecedent += $soldePrecedent;
            $totalGlobalSoldeFinal += $soldeCumul;
        }
        return [
            'result' => $finalResults,
            'totalGlobal' => [
                'soldePrecedent' => $totalGlobalSoldePrecedent,
                'totalEntree' => $totalGlobalEntree,
                'totalSortie' => $totalGlobalSortie,
                'soldeFinal' => $totalGlobalSoldeFinal,
            ],
        ];
    }


    /**
     * Calcule le solde des mois précédents jusqu'à un mois donné.
     */
    private function calculatePreviousMonthsBalance($year, $mois, $journalCode)
    {
        $soldeCumul = 0;

        // Parcours des mois précédents
        for ($i = 1; $i < $mois; $i++) {
            // Récupérer le solde initial pour chaque mois précédent
            $soldeIni = $this->soldeIniRepository->findAllSoldeIniByYear($year, $journalCode);
            if (!empty($soldeIni)) {
                $soldeCumul += (float) $soldeIni[0]['initialCredit']; // Ajouter le solde initial pour ce mois
            }

            // Récupérer toutes les entrées et sorties pour ce mois
            $dateDebutPrev = new \DateTimeImmutable("$year-$i-01 00:00:00");
            $dateFinPrev = new \DateTimeImmutable("$year-$i-" . date('t', strtotime("$year-$i-01")) . " 23:59:59");

            $queryBuilder = $this->createQueryBuilder('p')
                ->select('p.montantPaiement', 'p.type')
                ->leftJoin('p.journal', 'j')
                ->where('p.isDelete = :is_delete')
                ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
                ->andWhere('j.codeJnal = :journal')
                ->setParameter('is_delete', 0)
                ->setParameter('dateDebut', $dateDebutPrev)
                ->setParameter('dateFin', $dateFinPrev)
                ->setParameter('journal', $journalCode);

            $results = $queryBuilder->getQuery()->getResult();

            foreach ($results as $result) {
                $montant = is_numeric($result['montantPaiement']) ? (float) $result['montantPaiement'] : 0;

                if ($result['type'] === 'Dépense') {
                    $soldeCumul -= $montant; // Déduire la dépense
                } elseif ($result['type'] === 'Recette') {
                    $soldeCumul += $montant; // Ajouter la recette
                }
            }
        }

        return $soldeCumul;
    }





    public function findPaieReport(Request $request): array
    {
        $year = $request->query->getInt('year', date('Y'));
        $mois = $request->query->getInt('mois', date('m'));
        $journal = (string) $request->query->get('journal', null);

        // Gestion de la plage de dates en fonction de l'année et du mois
        $dateDebut = new \DateTimeImmutable("$year-$mois-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-$mois-" . date('t', strtotime("$year-$mois-01")) . " 23:59:59");

        // Requête principale pour récupérer les engagements
        $queryBuilder = $this->createQueryBuilder('p')
            ->select(
                'p.id',
                'COALESCE(e.libelle, \'N/A\') as libelleEngage',
                'p.datePaiement',
                'p.montantPaiement',
                'e.id as engaId',
                'p.type',
                'c.libelleCpt',
                'j.codeJnal',
                'e.typeEngage'
            )
            ->leftJoin('p.engagement', 'e')
            ->leftJoin('e.typeOperation', 'c')
            ->leftJoin('p.journal', 'j')
            ->where('p.isDelete = :is_delete')
            ->andWhere('e.isDelete = :is_delete')
            ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
            ->andWhere('j.codeJnal = :journal')
            ->groupBy('p.id')
            ->orderBy('p.datePaiement', 'ASC')
            ->setParameter('is_delete', 0)
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->setParameter('journal', $journal);


        // Exécution de la requête
        $results = $queryBuilder->getQuery()->getResult();


        // Récupérer le solde initial en fonction du journal
        $soldeIni = $this->soldeIniRepository->findAllSoldeIniByYear($year, $journal);
        $sole = $this->findOldSoldeInni($journal, $mois, $year);


        // Initialisation des variables
        $totalDepense = 0;
        $totalRecette = 0;
        $soldeCumul = 0; // Valeur par défaut du solde initial

        // Si un solde initial existe pour le journal, l'utiliser
        if (!empty($soldeIni)) {
            $soldeCumul = (float) $soldeIni[0]['initialCredit']; // Prendre l'initialCredit du solde initial
        }

        // Si c'est janvier, le solde initial sera celui de la base de données
        if ($mois == 1 && !empty($soldeIni)) {
            $soldeCumul = (float) $soldeIni[0]['initialCredit']; // Solde initial en janvier
        } else {
            // Pour les autres mois, on additionne les soldes des mois précédents
            $soldeCumul = $sole;
        }

        $finalResults = [];

        // Parcourir les résultats et calculer le solde
        foreach ($results as $result) {
            $montant = is_numeric($result['montantPaiement']) ? (float) $result['montantPaiement'] : 0;

            if (!is_numeric($montant)) {
                throw new \Exception("Le montantPaiement n'est pas un nombre : " . json_encode($result));
            }
            $idPadded = str_pad($result['engaId'], 5, '0', STR_PAD_LEFT); // Format ID sur 5 chiffres

            $bonEngagement = match ($result['typeEngage']) {
                'Ordinaire' => "BE N°" . $idPadded,
                'Special' => "EX N°" . $idPadded,
                'Virement' => ($result['type'] === 'Dépense') ? "VIE N°" . $idPadded : "VIR N°" . $idPadded,
                default => "N/A"
            };

            // Initialisation des valeurs pour 'entree' et 'sortie'
            $entree = 0;
            $sortie = 0;

            // Calculer le solde cumulatif et définir l'entrée ou la sortie
            if ($result['type'] === 'Dépense') {
                $totalDepense += $montant;
                $sortie = $montant;
                $soldeCumul -= $montant; // Déduire une dépense
            } elseif ($result['type'] === 'Recette') {
                $totalRecette += $montant;
                $entree = $montant;
                $soldeCumul += $montant; // Ajouter une recette
            }

            // Ajouter la ligne avec 'entree', 'sortie', et le solde cumulatif
            $finalResults[] = [
                'id' => $result['id'],
                'bonEngagement' => $bonEngagement,
                'libelleEngage' => $result['libelleEngage'],
                'datePaiement' => $result['datePaiement'],
                'entree' => $entree,     // Montant pour une recette
                'sortie' => $sortie,     // Montant pour une dépense
                'type' => $result['type'],
                'Ligne' => isset($result['libelleCpt']) ? $result['libelleCpt'] : 'N/A',
                'codeJnal' => $result['codeJnal'],
                'soldeCumul' => $soldeCumul, // Solde mis à jour
            ];
        }
        $soldeIni = $this->soldeIniRepository->findAllSoldeIniByYear($year, $journal);

        return [
            'result' => $finalResults, // Le tableau final avec les colonnes 'entree' et 'sortie'
            'solde' => $sole,             // Ancien solde
            'totalDepense' => $totalDepense,
            'totalRecette' => $totalRecette,
            'totalCumul' => $soldeCumul,  // Ajouter le totalCumul ici
        ];
    }









    // public function findPaieReport(Request $request): array
    // {
    //     $year = $request->query->getInt('year', date('Y'));
    //     $mois = $request->query->getInt('mois', date('m'));
    //     $journal = (string) $request->query->get('journal', null);

    //     // Gestion de la plage de dates en fonction de l'année et du mois
    //     $dateDebut = new \DateTimeImmutable("$year-$mois-01 00:00:00");
    //     $dateFin = new \DateTimeImmutable("$year-$mois-" . date('t', strtotime("$year-$mois-01")) . " 23:59:59");

    //     // Requête principale pour récupérer les engagements
    //     $queryBuilder = $this->createQueryBuilder('p')
    //         ->select(
    //             'p.id',
    //             'COALESCE(e.libelle, \'N/A\') as libelleEngage',
    //             'p.datePaiement',
    //             'p.montantPaiement',
    //             'p.type',
    //             'j.codeJnal'
    //         )
    //         ->leftJoin('p.engagement', 'e')
    //         ->leftJoin('p.journal', 'j')
    //         ->where('p.isDelete = :is_delete')
    //         ->andWhere('p.datePaiement BETWEEN :dateDebut AND :dateFin')
    //         ->groupBy('p.id')
    //         ->setParameter('is_delete', 0)
    //         ->setParameter('dateDebut', $dateDebut)
    //         ->setParameter('dateFin', $dateFin);

    //     // Si un journal est spécifié, ajoute un filtre pour le journal
    //     if ($journal) {
    //         $queryBuilder->andWhere('j.codeJnal = :journal')
    //             ->setParameter('journal', $journal);
    //     }

    //     $soldeIni = $this->soldeIniRepository->findAllSoldeIniByYear($year);
    //     $sole = $this->findOldSoldeInni($journal, $mois, $year);
    //     // Exécution de la requête
    //     $results = $queryBuilder->getQuery()->getResult();

    //     return [
    //         'paiement' => $results,              // Les entités récupérées
    //         'soleIni' => $soldeIni,
    //         'sole' => $sole,
    //     ];
    // }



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

            ->select('p', 'COALESCE(j.codeJnal, 0) as codeJnal')
            ->leftJoin('p.journal', 'j') // Jointure avec la table des journaux
            ->groupBy('p.id')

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
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('p.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        if ($journal) {
            $queryBuilder->andWhere('j.codeJnal = :journal')
                ->setParameter('journal', $journal);
        }

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        //$totalItems = (clone $queryBuilder)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();
        // Clonage du QueryBuilder principal pour conserver les mêmes conditions

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        // $totalItems = (clone $queryBuilder)->select('COUNT(p.id)')->getQuery()->getSingleScalarResult();
        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('p.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('p.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;


        foreach ($items as $paiementData) {
            // Si $paiementData est un tableau, accède aux objets correctement
            if (is_array($paiementData) && isset($paiementData[0]) && $paiementData[0] instanceof \App\Entity\Acct\Paiement) {
                $paiement = $paiementData[0];
            } else {
                $paiement = $paiementData; // Déjà un objet
            }

            $engagement = $paiement->getEngagement();
            $typePaiement = $paiement->getType();

            if ($engagement) {
                $idPadded = str_pad($engagement->getId(), 5, '0', STR_PAD_LEFT);
                $typeEngage = $engagement->getTypeEngage();

                $numeroBon = match ($typeEngage) {
                    'Ordinaire' => "BE N°" . $idPadded,
                    'Special' => "EX N°" . $idPadded,
                    'Virement' => match ($typePaiement) {
                            'Dépense' => "VIE N°" . $idPadded,
                            'Recette' => "VIR N°" . $idPadded,
                            default => "VR N°" . $idPadded
                        },
                    default => "N/A"
                };

                $paiement->setNumeroBon($numeroBon);
            }
        }


        // return $data;
        return [
            'paiement' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }

    //    /**
    //     * @return Paiement[] Returns an array of Paiement objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('s.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Paiement
    //    {
    //        return $this->createQueryBuilder('s')
    //            ->andWhere('s.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
