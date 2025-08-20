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
            ->leftJoin('l.taches', 't') // On récupère les tâches associées
            ->where('l.isDelete = :isDelete')
            ->andWhere('(t.isArchive = false OR t.id IS NULL)') // Tâche non archivée ou pas de tâche
            ->setParameter('isDelete', false)
            ->groupBy('l.id') // Pour éviter les doublons
            ->getQuery()
            ->getResult();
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

        if ($isArchive == 'false') {
            $queryBuilder
                ->leftJoin('l.taches', 't') // Jointure avec les tâches associées
                ->andWhere('(t.isArchive = false OR t.id IS NULL)');
        } elseif ($isArchive == 'true') {
            $queryBuilder
                ->leftJoin('l.taches', 't')
                ->andWhere('t.isArchive = true');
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




    public function findAllArchiveLivrablebyProjet(Request $request, array $searchFields = []): array
    {
        $projet = (int) $request->query->get('projet', null);

        $queryBuilder = $this->createQueryBuilder('l')
            ->select('l', 't')
            ->leftJoin('l.taches', 't') // Associe les tâches aux livrables
            ->andWhere('l.isDelete = :isDelete')
            ->andWhere('t.isDelete = :isDelete')
            ->andWhere('l.projet = :projet')
            ->andWhere('t.isArchive = true') // Sélectionne uniquement les livrables avec des tâches archivées
            ->setParameter('projet', $projet)
            ->setParameter('tisDelete', false)
            ->setParameter('isDelete', false) // isDelete doit être `false` pour récupérer les livrables actifs
            ->orderBy('l.id', 'ASC') // Tri par ID (optionnel)
        ;

        $items = $queryBuilder
            ->getQuery()
            ->getResult();

        // Pour chaque livrable, enrichir les tâches avec is_flash
        $livrablesWithTasks = array_map(function ($livrable) {
            $taches = [];
            if (method_exists($livrable, 'getTaches')) {
                foreach ($livrable->getTaches() as $tache) {
                    $isFlash = false;
                    $listeTache = null;
                    if (method_exists($tache, 'getListeTache')) {
                        $listeTache = $tache->getListeTache();
                        if ($listeTache && method_exists($listeTache, 'getPeriodicite')) {
                            $periodicite = $listeTache->getPeriodicite();
                            if (!empty($periodicite)) {
                                $isFlash = true;
                            }
                        }
                    }
                    $taches[] = [
                        'id' => $tache->getId(),
                        'nomTache' => $tache->getNomTache(),
                        'dateDebut' => $tache->getDateDebut()?->format('c'),
                        'dateFin' => $tache->getDateFin()?->format('c'),
                        'statut' => $tache->getStatut(),
                        'dependance' => $tache->getDependance(),
                        'justificatifAchevement' => $tache->getJustificatifAchevement(),
                        'niveauPriorite' => $tache->getNiveauPriorite(),
                        'Commentaire' => $tache->getCommentaire(),
                        'createdAt' => $tache->getCreatedAt()?->format('c'),
                        'updatedAt' => $tache->getUpdatedAt()?->format('c'),
                        'pieceJointes' => $tache->getPieceJointes()?->toArray(),
                        'actualites' => $tache->getActualites()?->toArray(),
                        'commentaires' => $tache->getCommentaires()?->toArray(),
                        'difficulteRencontres' => $tache->getDifficulteRencontres()?->toArray(),
                        'responsable' => $tache->getResponsable(),
                        'documentType' => $tache->getDocumentType(),
                        'isArchive' => $tache->getIsArchive(),
                        'listeTache' => $listeTache,
                        'numeroOrdre' => $tache->getNumeroOrdre(),
                        'is_flash' => $isFlash
                    ];
                }
            }
            return [
                'id' => $livrable->getId(),
                'nomLivrable' => $livrable->getNomLivrable(),
                'dateDebut' => $livrable->getDateDebut()?->format('c'),
                'dateFin' => $livrable->getDateFin()?->format('c'),
                'responsable' => $livrable->getResponsable(),
                'modele' => $livrable->getModele(),
                'taches' => $taches
            ];
        }, $items);

        return $livrablesWithTasks;
    }



/* public function findAllLivrablebyProjet(Request $request): array
{
    $projet = (int) $request->query->get('projet');
    $withArchives = filter_var($request->query->get('with_archives', false), FILTER_VALIDATE_BOOLEAN);

    $queryBuilder = $this->createQueryBuilder('l')
        ->select('l', 't')
        ->leftJoin('l.taches', 't')
        ->andWhere('l.isDelete = :isDelete')
        ->andWhere('t.isDelete = :tisDelete')
        ->andWhere('l.projet = :projet')
        ->setParameter('isDelete', false)
        ->setParameter('tisDelete', false)
        ->setParameter('projet', $projet)
        ->orderBy('l.id', 'ASC');

    if (!$withArchives) {
        $queryBuilder->andWhere('t.isArchive = false');
    }

    $livrables = $queryBuilder->getQuery()->getResult();

    // Injecte le champ is_flash dans chaque tâche
    foreach ($livrables as $livrable) {
        foreach ($livrable->getTaches() as $tache) {
            $isFlash = false;
            $listeTache = $tache->getListeTache();
            if ($listeTache && $listeTache->getPeriodicite()) {
                $isFlash = true;
            }
            $tache->is_flash = $isFlash;
        }
    }

    return ['items' => $livrables];
} */

/* public function findAllLivrablebyProjet(Request $request, array $searchFields = []): array
{
    $projet = (int) $request->query->get('projet', null);
    $showArchived = $request->query->getBoolean('showArchived', false); // Paramètre booléen pour afficher ou non les tâches archivées

    $queryBuilder = $this->createQueryBuilder('l')
        ->select('l', 't')
        ->leftJoin('l.taches', 't')
        ->andWhere('l.isDelete = :isDelete')
        ->andWhere('l.projet = :projet')
        ->setParameter('projet', $projet)
        ->setParameter('isDelete', false)
        ->orderBy('l.id', 'ASC')
        ->setMaxResults(5);

    if ($showArchived) {
        // On veut toutes les tâches non supprimées, archivées incluses
        $queryBuilder->andWhere('t.isDelete = :tisDelete')
            ->setParameter('tisDelete', false);
    } else {
        // On exclut les tâches archivées
        $queryBuilder->andWhere('t.isDelete = :tisDelete')
            ->andWhere('(t.isArchive = false OR t.id IS NULL)')
            ->setParameter('tisDelete', false);
    }

    $livrables = $queryBuilder->getQuery()->getResult();

    foreach ($livrables as $livrable) {
        $livrableIsFlash = false;

        foreach ($livrable->getTaches() as $tache) {
            $isFlash = false;
            $listeTache = null;

            if (method_exists($tache, 'getListeTache')) {
                $listeTache = $tache->getListeTache();

                if ($listeTache && method_exists($listeTache, 'getPeriodicite')) {
                    $periodicite = $listeTache->getPeriodicite();

                    if (!empty($periodicite)) {
                        $isFlash = true;
                    }
                }
            }

            // Ajout dynamique du champ is_flash dans la tâche
            $tache->is_flash = $isFlash;

            if ($isFlash) {
                $livrableIsFlash = true;
            }
        }

        // Ajout dynamique du champ is_flash dans le livrable
        $livrable->is_flash = $livrableIsFlash;
    }

    return $livrables;
} */

/* public function findAllLivrablebyProjet(Request $request, array $searchFields = []): array
{
    $projet = (int) $request->query->get('projet', null);
    if (!$projet) {
        throw new \InvalidArgumentException('Projet ID is required');
    }
    $showArchived = $request->query->getBoolean('showArchived', false);

    $queryBuilder = $this->createQueryBuilder('l')
        ->select('l', 't')
        ->leftJoin('l.taches', 't', 'WITH', 't.isDelete = :tisDelete')
        ->andWhere('l.isDelete = :isDelete')
        ->andWhere('l.projet = :projet')
        ->setParameter('projet', $projet)
        ->setParameter('isDelete', false)
        ->setParameter('tisDelete', false)
        ->orderBy('l.id', 'ASC')
        ->setMaxResults(5);

    if (!$showArchived) {
        $queryBuilder->andWhere('(t.isArchive = false OR t.id IS NULL)');
    }

    $livrables = $queryBuilder->getQuery()->getResult();

    $result = [];
    foreach ($livrables as $livrable) {
        $livrableData = ['livrable' => $livrable, 'is_flash' => false, 'taches' => []];
        foreach ($livrable->getTaches() as $tache) {
            $isFlash = false;
            if (method_exists($tache, 'getListeTache')) {
                $listeTache = $tache->getListeTache();
                if ($listeTache && method_exists($listeTache, 'getPeriodicite')) {
                    $periodicite = $listeTache->getPeriodicite();
                    error_log('Periodicite for tache ' . $tache->getId() . ': ' . print_r($periodicite, true));
                    $isFlash = !empty($periodicite);
                }
            }
            $livrableData['taches'][] = ['tache' => $tache, 'is_flash' => $isFlash];
            $livrableData['is_flash'] = $livrableData['is_flash'] || $isFlash;
        }
        $result[] = $livrableData;
    }

    return $result;
} */

public function findAllLivrablebyProjet(Request $request, array $searchFields = []): array
    {
        $projet = (int) $request->query->get('projet', null);
        if (!$projet) {
            throw new \InvalidArgumentException('Projet ID is required');
        }
        $showArchived = $request->query->getBoolean('showArchived', false);

        $queryBuilder = $this->createQueryBuilder('l')
            ->select('l, t, p, g, u, s, m')
            ->leftJoin('l.taches', 't', 'WITH', 't.isDelete = :tisDelete')
            ->leftJoin('l.projet', 'p')
            ->leftJoin('p.groupeTravail', 'g')
            ->leftJoin('p.gestionnaire', 'u')
            ->leftJoin('p.superviseur', 's')
            ->leftJoin('l.modele', 'm')
            ->andWhere('l.isDelete = :isDelete')
            ->andWhere('l.projet = :projet')
            ->setParameter('projet', $projet)
            ->setParameter('isDelete', false)
            ->setParameter('tisDelete', false)
            ->orderBy('l.id', 'ASC');

        if (!$showArchived) {
            $queryBuilder->andWhere('(t.isArchive = false OR t.id IS NULL)');
        }

        $livrables = $queryBuilder->getQuery()->getResult();

        $items = [];
        foreach ($livrables as $livrable) {
            $livrableIsFlash = false;
            $tachesArray = [];
            $prefix = $livrable->getModele() 
                ? $livrable->getModele()->getNomModele() 
                : $livrable->getNomLivrable();
            $words = preg_split('/[\s-]+/', trim($prefix));
            $prefix = '';
            foreach ($words as $word) {
                if (!empty($word)) {
                    $prefix .= $word[0];
                }
            }
            $prefix = strtoupper(substr($prefix, 0, 10));
            $livrableIdentifier = $prefix . '-' . $livrable->getId();

            foreach ($livrable->getTaches() as $tache) {
                $isFlash = false;
                if (method_exists($tache, 'getListeTache')) {
                    $listeTache = $tache->getListeTache();
                    if ($listeTache && method_exists($listeTache, 'getPeriodicite')) {
                        $periodicite = $listeTache->getPeriodicite();
                        error_log('Periodicite for tache ' . $tache->getId() . ': ' . print_r($periodicite, true));
                        $isFlash = !empty($periodicite);
                    }
                }
                $livrableIsFlash = $livrableIsFlash || $isFlash;

                $tacheIdentifier = $prefix . '-' . $livrable->getId() . '-' . $tache->getId();

                $tachesArray[] = [
                    'id' => $tache->getId(),
                    'projet' => $tache->getProjet() ? [
                        'id' => $tache->getProjet()->getId(),
                        'name' => $tache->getProjet()->getName(),
                        'budgetObjectif' => $tache->getProjet()->getBudgetObjectif(),
                        'montant' => $tache->getProjet()->getMontant(),
                        'dateDebut' => $tache->getProjet()->getDateDebut() ? $tache->getProjet()->getDateDebut()->format('c') : null,
                        'dateFin' => $tache->getProjet()->getDateFin() ? $tache->getProjet()->getDateFin()->format('c') : null,
                        'ficheValidation' => $tache->getProjet()->getFicheValidation(),
                        'gestionnaire' => $tache->getProjet()->getGestionnaire() ? [
                            'id' => $tache->getProjet()->getGestionnaire()->getId(),
                            'lastName' => $tache->getProjet()->getGestionnaire()->getLastName(),
                        ] : null,
                        'delegue' => $tache->getProjet()->getDelegue() ? [
                            'id' => $tache->getProjet()->getDelegue()->getId(),
                            'lastName' => $tache->getProjet()->getDelegue()->getLastName(),
                        ] : null,
                        'superviseur' => $tache->getProjet()->getSuperviseur() ? [
                            'id' => $tache->getProjet()->getSuperviseur()->getId(),
                            'lastName' => $tache->getProjet()->getSuperviseur()->getLastName(),
                        ] : null,
                        'indicateur' => $tache->getProjet()->getIndicateur() ?? [],
                        'duree' => $tache->getProjet()->getDuree(),
                        'groupeTravail' => $tache->getProjet()->getGroupeTravail() ? [
                            'id' => $tache->getProjet()->getGroupeTravail()->getId(),
                            'name' => $tache->getProjet()->getGroupeTravail()->getName(),
                            'membre' => $tache->getProjet()->getGroupeTravail()->getMembre(),
                            'departement' => $tache->getProjet()->getGroupeTravail()->getDepartement(),
                        ] : null,
                    ] : null,
                    'nomTache' => $tache->getNomTache(),
                    'dateDebut' => $tache->getDateDebut() ? $tache->getDateDebut()->format('c') : null,
                    'dateFin' => $tache->getDateFin() ? $tache->getDateFin()->format('c') : null,
                    'statut' => $tache->getStatut(),
                    'dependance' => $tache->getDependance(),
                    'justificatifAchevement' => $tache->getJustificatifAchevement(),
                    'niveauPriorite' => $tache->getNiveauPriorite(),
                    'Commentaire' => $tache->getCommentaire(),
                    'createdAt' => $tache->getCreatedAt() ? $tache->getCreatedAt()->format('c') : null,
                    'updatedAt' => $tache->getUpdatedAt() ? $tache->getUpdatedAt()->format('c') : null,
                    'pieceJointes' => $tache->getPieceJointes() ? $tache->getPieceJointes()->toArray() : [],
                    'actualites' => $tache->getActualites() ? $tache->getActualites()->toArray() : [],
                    'commentaires' => $tache->getCommentaires() ? $tache->getCommentaires()->toArray() : [],
                    'difficulteRencontres' => $tache->getDifficulteRencontres() ? $tache->getDifficulteRencontres()->toArray() : [],
                    'responsable' => $tache->getResponsable() ? [
                        'id' => $tache->getResponsable()->getId(),
                        'lastName' => $tache->getResponsable()->getLastName(),
                    ] : null,
                    'documentType' => $tache->getDocumentType(),
                    'isArchive' => $tache->getIsArchive(),
                    'listeTache' => $tache->getListeTache() ? [
                        'id' => $tache->getListeTache()->getId(),
                        'nomTache' => $tache->getListeTache()->getNomTache(),
                        'periodicite' => $tache->getListeTache()->getPeriodicite(),
                        'groupe' => $tache->getListeTache()->getGroupe(),
                    ] : null,
                    'numeroOrdre' => $tache->getNumeroOrdre(),
                    'is_flash' => $isFlash,
                    'identifier' => $tacheIdentifier,
                ];
            }

            $items[] = [
                'id' => $livrable->getId(),
                'projet' => $livrable->getProjet() ? [
                    'id' => $livrable->getProjet()->getId(),
                    'name' => $livrable->getProjet()->getName(),
                    'budgetObjectif' => $livrable->getProjet()->getBudgetObjectif(),
                    'montant' => $livrable->getProjet()->getMontant(),
                    'dateDebut' => $livrable->getProjet()->getDateDebut() ? $livrable->getProjet()->getDateDebut()->format('c') : null,
                    'dateFin' => $livrable->getProjet()->getDateFin() ? $livrable->getProjet()->getDateFin()->format('c') : null,
                    'ficheValidation' => $livrable->getProjet()->getFicheValidation(),
                    'gestionnaire' => $livrable->getProjet()->getGestionnaire() ? [
                        'id' => $livrable->getProjet()->getGestionnaire()->getId(),
                        'lastName' => $livrable->getProjet()->getGestionnaire()->getLastName(),
                    ] : null,
                    'delegue' => $livrable->getProjet()->getDelegue() ? [
                        'id' => $livrable->getProjet()->getDelegue()->getId(),
                        'lastName' => $livrable->getProjet()->getDelegue()->getLastName(),
                    ] : null,
                    'superviseur' => $livrable->getProjet()->getSuperviseur() ? [
                        'id' => $livrable->getProjet()->getSuperviseur()->getId(),
                        'lastName' => $livrable->getProjet()->getSuperviseur()->getLastName(),
                    ] : null,
                    'indicateur' => $livrable->getProjet()->getIndicateur() ?? [],
                    'duree' => $tache->getProjet()->getDuree(),
                    'groupeTravail' => $livrable->getProjet()->getGroupeTravail() ? [
                        'id' => $livrable->getProjet()->getGroupeTravail()->getId(),
                        'name' => $livrable->getProjet()->getGroupeTravail()->getName(),
                        'membre' => $livrable->getProjet()->getGroupeTravail()->getMembre(),
                        'departement' => $livrable->getProjet()->getGroupeTravail()->getDepartement(),
                    ] : null,
                ] : null,
                'nomLivrable' => $livrable->getNomLivrable(),
                'dateDebut' => $livrable->getDateDebut() ? $livrable->getDateDebut()->format('c') : null,
                'dateFin' => $livrable->getDateFin() ? $livrable->getDateFin()->format('c') : null,
                'responsable' => $livrable->getResponsable() ? [
                    'id' => $livrable->getResponsable()->getId(),
                    'lastName' => $livrable->getResponsable()->getLastName(),
                ] : null,
                'taches' => $tachesArray,
                'modele' => $livrable->getModele() ? [
                    'id' => $livrable->getModele()->getId(),
                    'nomModele' => $livrable->getModele()->getNomModele(),
                ] : null,
                'is_flash' => $livrableIsFlash,
                'identifier' => $livrableIdentifier,
            ];
        }

        return [$items];
    }


    public function findLivrablesByProjectAndPeriod(int $projectId, \DateTime $start, \DateTime $end): array
    {
        return $this->createQueryBuilder('l')
            ->leftJoin('l.projet', 'p')->addSelect('p')
            ->leftJoin('l.responsable', 'u')->addSelect('u')
            ->where('l.projet = :project')
            ->andWhere('l.dateFin > :end')
            ->andWhere('l.isDelete = false')
            ->setParameter('project', $projectId)
            ->setParameter('end', $end)
            ->getQuery()
            ->getResult();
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
