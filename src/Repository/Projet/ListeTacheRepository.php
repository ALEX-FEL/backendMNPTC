<?php

namespace App\Repository\Projet;

use App\Entity\Core\User;
use App\Entity\Projet\Tache;
use App\Entity\Projet\ListeTache;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<ListeTache>
 */
class ListeTacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ListeTache::class);
    }






    public function findAllListeTache(): array
    {
        return $this->createQueryBuilder('l')
            ->select('l')
            ->where('l.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteListeTache(): int
    {
        return $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->where('l.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function getUsersFromJson(mixed $userIdsJson): array
{
    if ($userIdsJson === null) {
        return [];
    }

    if (is_string($userIdsJson)) {
        $decoded = json_decode($userIdsJson, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $userIds = $decoded;
        } else {
            return [];
        }
    } else {
        $userIds = $userIdsJson;
    }

    if (empty($userIds) || !is_array($userIds)) {
        return [];
    }

    return $this->getEntityManager()->getRepository(User::class)
        ->createQueryBuilder('u')
        ->where('u.id IN (:ids)')
        ->setParameter('ids', $userIds)
        ->getQuery()
        ->getResult();
}




  public function findAllData(Request $request, array $searchFields = []): array
    {
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = (string) $request->query->get('order_by', 'DESC');
        $isDelete = $request->query->get('is_delete', 'false');
        $startDate = (string) $request->query->get('start_date');
        $endDate = (string) $request->query->get('end_date');
        $year = (string) $request->query->get('year');
        $date = (string) $request->query->get('date');
        $livrable = $request->query->getInt('livrable', 0);
        $modele = $request->query->getInt('modele', 0);

        if ($limit === 0) {
            $limit = null;
        }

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
            ->leftJoin('l.modele', 'm')
            ->groupBy('l.id');

        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("l.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        if ($startDate) {
            $queryBuilder->andWhere('l.createdAt >= :startDate')
                ->setParameter('startDate', new \DateTime($startDate));
        }

        if ($endDate) {
            $queryBuilder->andWhere('l.createdAt <= :endDate')
                ->setParameter('endDate', new \DateTime($endDate));
        }

        if ($date) {
            $queryBuilder->andWhere('l.createdAt BETWEEN :date1 AND :date2')
                ->setParameter('date1', new \DateTime($date . ' 00:00:01'))
                ->setParameter('date2', new \DateTime($date . ' 23:59:59'));
        }

        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");
            $queryBuilder
                ->andWhere('l.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear);
        }

        if ($modele) {
            $queryBuilder
                ->andWhere('m.id = :modele')
                ->setParameter('modele', $modele);
        }

        if ($livrable) {
            $queryBuilder
                ->leftJoin('m.livrables', 'li')
                ->andWhere('li.id = :livrable')
                ->setParameter('livrable', $livrable);
        }

        if ($isDelete === 'false') {
            $queryBuilder->andWhere('l.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete === 'true') {
            $queryBuilder->andWhere('l.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());

        if ($limit !== null) {
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)
                ->setMaxResults($limit)
                ->orderBy('l.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        } else {
            $items = $queryBuilder
                ->orderBy('l.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        }

        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // ================================================
        // Partie MAJ : Récupérer les IDs de listeTache associées aux tâches créées pour ce livrable
        // ================================================

        $livrableTachesListeIds = [];

        if ($livrable) {
            $livrableTaches = $this->getEntityManager()->getRepository(Tache::class)
                ->createQueryBuilder('t')
                ->select('IDENTITY(t.listeTache) AS listeTacheId')
                ->where('t.livrable = :livrable')
                ->andWhere('t.isDelete = :tisDelete')
                ->andWhere('t.listeTache IS NOT NULL')
                ->setParameter('tisDelete', false)
                ->setParameter('livrable', $livrable)
                ->getQuery()
                ->getArrayResult();

            $livrableTachesListeIds = array_column($livrableTaches, 'listeTacheId');
        }

        // ================================================
        // Injecter isChoose par rapport à l'id (plus par le nom)
        // ================================================

        $itemsWithIsChoose = array_map(function ($liaison) use ($livrableTachesListeIds) {
            $listeTacheId = $liaison->getId();
        
            // Récupérer la liste JSON des IDs utilisateurs dans la colonne groupe
            $groupeJson = $liaison->getGroupe()?? '[]';  // Assure-toi que getGroupe() retourne le JSON string
        
            // Récupérer les utilisateurs associés
            $users = $this->getUsersFromJson($groupeJson);
        
            // Transformer les utilisateurs en tableau simple
            $usersData = array_map(function ($user) {
                return [
                    'id' => $user->getId(),
                    'lastName' => $user->getLastName(),
                    // ajoute d'autres champs si besoin
                ];
            }, $users);
        
            return [
                'id' => $listeTacheId,
                'modeleTache' => $liaison->getModele(),
                'nomTache' => $liaison->getNomTache(),
                'responsable' => $liaison->getResponsable(),
                'periodicite' => $liaison->getPeriodicite(),
                'isAll' => $liaison->getIsAll(),
                'isChoose' => in_array($listeTacheId, $livrableTachesListeIds),
                'groupeUsers' => $usersData,  // <-- ajout ici
            ];
        }, $items);

        return [
            'ListeTache' => $itemsWithIsChoose,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }








    //    /**
    //     * @return ListeTache[] Returns an array of ListeTache objects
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

    //    public function findOneBySomeField($value): ?ListeTache
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}