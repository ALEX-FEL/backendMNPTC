<?php

namespace App\Repository\Core;

use App\Entity\Core\Access;
use App\Exception\InvalidArgumentException;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Access>
 */
class AccessRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Access::class);
    }

    public function countDeleteAccess(): int
    {
        return $this->createQueryBuilder('a')
            ->select('COUNT(a.id)')
            ->where('a.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllUserData(Request $request): array
    {
        // Get user ID from the request and validate it
        $userId = $request->query->getInt('user');

        if (!$userId) {
            throw new \InvalidArgumentException("User ID is required.");
        }

        return $this->createQueryBuilder('a')
            ->select('a', 'ra.ajout', 'ra.edition', 'ra.suppression')
            ->leftJoin('a.RoleAccess', 'ra')
            ->leftJoin('ra.role', 'role')
            ->leftJoin('role.userRoles', 'userRole')
            ->leftJoin('userRole.user', 'u')
            ->where('a.isDelete = :isDelete')
            ->andWhere('u.id = :userId')
            ->setParameter('userId', $userId)
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult();
    }

    public function findforUserData(int $user): array
    {
        // Get user ID from the request and validate it
        $userId = $user;

        if (!$userId) {
            throw new \InvalidArgumentException("User ID is required.");
        }

        return $this->createQueryBuilder('a')
        ->leftJoin('a.RoleAccess', 'ra')
        ->addSelect('ra')
        ->leftJoin('ra.role', 'role')
        ->leftJoin('role.userRoles', 'userRole')
        ->leftJoin('userRole.user', 'u')
        ->where('a.isDelete = :isDelete')
        ->andWhere('u.id = :userId')
        ->setParameter('userId', $userId)
        ->setParameter('isDelete', false)
        ->getQuery()
        ->getResult();
    }




    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $categorie = (string) $request->query->get('categorie');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date
        $userId = $request->query->getInt('user');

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

        $queryBuilder = $this->createQueryBuilder('a')


            ->select('a', 'ra.ajout', 'ra.edition', 'ra.suppression')
            ->groupBy('a.id')  // Groupement par utilisateur
            ->leftJoin('a.RoleAccess', 'ra')
            ->leftJoin('ra.role', 'role')
            ->leftJoin('role.userRoles', 'userRole')
            ->leftJoin('userRole.user', 'u')


            // ->andWhere('a.id = :compteId')
            // ->setParameter('tierId', $compteId)
            // ->getQuery()
            // ->getResult()
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("a.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('a.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('a.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('a.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('a.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }

        if ($userId) {

            $queryBuilder->andWhere('u.id = :userId');
            $queryBuilder->setParameter('userId', $userId);
        }


        if ($categorie) {

            $queryBuilder->andWhere('a.categorie = :categorie');
            $queryBuilder->setParameter('categorie', $categorie);
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('a.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('a.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }



        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        //$totalItems = (clone $queryBuilder)->select('COUNT(a.id)')->getQuery()->getSingleScalarResult();
        $totalItems = count($queryBuilder->getQuery()->getResult());
        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('a.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('a.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'items' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }


    public function findAllAccess(): array
    {
        return $this->createQueryBuilder('a')
            ->select('a.id', 'a.name') // Utilise 'N/A' si lastName est null
            ->where('a.isDelete = :is_delete') // Filtre sur les utilisateurs non supprimés
            ->setParameter('is_delete', 0)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    public function getAccessGroupedByCategoryWithRoleStatus(int $roleId): array
    {
        $qb = $this->createQueryBuilder('a')
            ->select('a.id AS accessId, a.name AS accessName, a.description AS accessDescription, a.categorie, ra.ajout, ra.edition, ra.suppression, 
              CASE WHEN ra.id IS NOT NULL THEN true ELSE false END AS isAssigned')
            ->leftJoin('a.RoleAccess', 'ra', 'WITH', 'ra.access = a.id AND ra.role = :roleId') // Correct : Relation correcte avec RoleAccess
            ->leftJoin('ra.role', 'r') // Jointure avec Role
            ->andWhere('a.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->setParameter('roleId', $roleId)
            ->orderBy('a.categorie', 'ASC');

        $results = $qb->getQuery()->getResult();

        // Regrouper par catégorie
        $grouped = [];
        foreach ($results as $result) {
            $category = $result['categorie'] ?? 'Uncategorized';
            $grouped[$category][] = [
                'accessId' => $result['accessId'],
                'accessName' => $result['accessName'],
                'isAssigned' => (bool) $result['isAssigned'],
                'ajout' => (bool) $result['ajout'],
                'edition' => (bool) $result['edition'],
                'suppression' => (bool) $result['suppression'],
            ];
        }

        return $grouped;
    }





    //    /**
//     * @return Access[] Returns an array of Access objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('a.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

    //    public function findOneBySomeField($value): ?Access
//    {
//        return $this->createQueryBuilder('a')
//            ->andWhere('a.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
