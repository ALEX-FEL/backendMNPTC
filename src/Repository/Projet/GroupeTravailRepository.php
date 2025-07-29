<?php

namespace App\Repository\Projet;

use App\Entity\Projet\GroupeTravail;
use App\Entity\Projet\Projet;
use App\Entity\Core\User;
use App\Exception\InvalidArgumentException;
use App\Repository\Core\UserRepository;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<GroupeTravail>
 */
class GroupeTravailRepository extends ServiceEntityRepository
{
    // public function __construct(
    //     ManagerRegistry $registry
    //     private GroupeTravailRepository $groupeTravailRepository,
    //     )
    // {
    //     parent::__construct($registry, GroupeTravail::class);
    // }
    public function __construct(
        ManagerRegistry $registry,
        private UserRepository $userRepository
    ) {
        parent::__construct($registry, GroupeTravail::class);
    }


    

    public function findAllGroupeTravail(): array
    {
        return $this->createQueryBuilder('g')
            ->select('g')
            ->where('g.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteGroupeTravail(): int
    {
        return $this->createQueryBuilder('g')
            ->select('COUNT(g.id)')
            ->where('g.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    

    public function getMembre(GroupeTravail $Membre): array
    {
        // Récupère le JSON ou tableau des IDs de gestionnaires délégués
        $MembreIds = $Membre->getMembre();

        // Si c'est du JSON stocké en string :
        if (is_string($MembreIds)) {
            $decoded = json_decode($MembreIds, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $MembreIds = $decoded;
            } else {
                return []; // En cas d'erreur de décodage JSON
            }
        }

        if (empty($MembreIds) || !is_array($MembreIds)) {
            return [];
        }

        // Récupérer les Users à partir des IDs
        return $this->getEntityManager()->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.id IN (:ids)')
            ->setParameter('ids', $MembreIds)
            ->getQuery()
            ->getResult();
    }


    public function getMembresFromProjet(Projet $projet): array
    {
        $groupe = $projet->getGroupeTravail();

        if (!$groupe) {
            return [];
        }

        // Si "isAll" est activé, on retourne tous les users du type spécifique
        if ($groupe->getIsAll()) {
            return $this->userRepository->finduserByType(42);
        }

        // Sinon on récupère les IDs du tableau "membre"
        $membreIds = $groupe->getMembre();

        if (empty($membreIds) || !is_array($membreIds)) {
            return [];
        }

        return $this->getEntityManager()->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.id IN (:ids)')
            ->setParameter('ids', $membreIds)
            ->getQuery()
            ->getResult();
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
        $queryBuilder = $this->createQueryBuilder('g')

            ->select('g')
            ->groupBy('g.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("g.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('g.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('g.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('g.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('g.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('g.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('g.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('g.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('g.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('g.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        $groupesWithMembres = [];
        foreach ($items as $groupe) {
            $membres = $this->getMembre($groupe); // ✔️ Correctement appelé

            $membresData = [];
            foreach ($membres as $membre) {
                $membresData[] = [
                    'id' => $membre->getId(),
                    'lastName' => $membre->getLastName(),
                ];
            }

            $groupesWithMembres[] = [
                'id' => $groupe->getId(),
                'name' => $groupe->getName(),
                'isAll' => $groupe->getIsAll(),
                'isDelete' => $groupe->getDelete(),
                'createdAt' => $groupe->getCreatedAt(),
                'updatedAt' => $groupe->getUpdatedAt(),
                'membres' => $membresData,
            ];
        }

        // return $data;
        return [
            'GroupeTravail' => $groupesWithMembres,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }



    //    /**
    //     * @return GroupeTravail[] Returns an array of GroupeTravail objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('g.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?GroupeTravail
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
