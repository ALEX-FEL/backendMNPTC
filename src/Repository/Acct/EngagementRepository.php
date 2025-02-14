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
    public function findUnpayedEngagement(int $year = null): array
    {
        if ($year === null) {
            $year = (int) date('Y');
        }

        // Définition des bornes de l'année
        $dateDebut = new \DateTimeImmutable("$year-01-01 00:00:00");
        $dateFin = new \DateTimeImmutable("$year-12-31 23:59:59");

        return $this->createQueryBuilder('e')
            ->select(
                'e.id',
                'e.mntHt',
                'COALESCE(e.libelle, \'N/A\') as libelleEngage',
                'COALESCE(SUM(p.montantPaiement), 0) as totalPaiements'
            )
            ->leftJoin('e.paiements', 'p', 'WITH', 'p.isDelete = 0')
            ->where('e.isDelete = :is_delete')
            ->andWhere('e.dateAchat BETWEEN :dateDebut AND :dateFin') // 
            ->groupBy('e.id')
            ->having('e.mntHt > COALESCE(SUM(p.montantPaiement), 0)')
            ->setParameter('is_delete', 0)
            ->setParameter('dateDebut', $dateDebut)
            ->setParameter('dateFin', $dateFin)
            ->getQuery()
            ->getResult();
    }


    public function findMontant($engage): int
    {
        // Récupérer le montant en fonction de l'engagement
        $result = $this->createQueryBuilder('e')
            ->select('e.mntHt')
            ->where('e.isDelete = :is_delete') // Filtrer les engagements non supprimés
            ->andWhere('e.id = :engage') // Filtrer par l'ID de l'engagement
            ->setParameter('is_delete', 0) // Paramètre pour 'is_delete' (non supprimé)
            ->setParameter('engage', $engage) // Paramètre pour l'ID de l'engagement
            ->getQuery()
            ->getOneOrNullResult(); // Utiliser getOneOrNullResult pour récupérer un seul résultat

        // Si un montant est trouvé, retourner sa valeur, sinon retourner 0
        if ($result) {
            return (int) $result['mntHt']; // Assurez-vous que 'mntHt' est accessible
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
