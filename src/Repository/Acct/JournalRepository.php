<?php

namespace App\Repository\Acct;

use App\Entity\Acct\Journal;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Journal>
 */
class JournalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Journal::class);
    }
    public function countDeleteJournal(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllTresorerie(): array
    {
        return $this->createQueryBuilder('j')
            ->select('j.id', 'COALESCE(j.codeJnal, \'N/A\') as codeJnal') // Utilise 'N/A' si lastName est null
            ->where('j.isDelete = :is_delete') // Filtre sur les utilisateurs non supprimés
            ->andWhere('j.type = :type')
            ->setParameter('is_delete', 0)
            ->setParameter('type', "Trésorerie")
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression


        // Si "limit" est égal à 0, désactive la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }


        $queryBuilder = $this->createQueryBuilder('j')

            ->select('j', 'COALESCE(SUM(CASE WHEN e.isDelete = :engage_is_delete THEN 1 ELSE 0 END), 0) as nbreEngagement', 'COALESCE(SUM(CASE WHEN v.isDelete = :vente_is_delete THEN 1 ELSE 0 END), 0) as nbreVente', 'COALESCE(SUM(CASE WHEN p.isDelete = :paie_is_delete THEN 1 ELSE 0 END), 0) as nbrePaiement')
            ->leftJoin('j.engagements', 'e') // Inclut tous les engagements
            ->leftJoin('j.recouvrements', 'v') // Inclut tous les engagements
            ->leftJoin('j.paiements', 'p') // Inclut tous les engagements
            ->setParameter('engage_is_delete', false) // Filtre sur les elements non supprimés
            ->setParameter('vente_is_delete', false) // Filtre sur les elements non supprimés
            ->setParameter('paie_is_delete', false) // Filtre sur les elements non supprimés
            ->groupBy('j.id') // Regrouper par NumCpt (car c'est l'identifiant de Compte)

        ;

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('j.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('j.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("j.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('j.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('j.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'journal' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }
    public function findID($idJournal): int
    {

        $lastID = $this->createQueryBuilder('j')
            ->select('j.id')
            ->where('j.codeJnal = :idJournal')
            ->setParameter('idJournal', $idJournal)
            ->getQuery()
            ->getSingleScalarResult();

        return $lastID !== null ? (int) $lastID : 0; // Retourne 0 si la valeur est null

    }


    //    /**
    //     * @return Journal[] Returns an array of Journal objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('j')
    //            ->andWhere('j.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('j.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Journal
    //    {
    //        return $this->createQueryBuilder('j')
    //            ->andWhere('j.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
