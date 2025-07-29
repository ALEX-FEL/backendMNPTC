<?php

namespace App\Repository\Projet;

use App\Entity\Projet\ModeleTache;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;


/** 
 * @extends ServiceEntityRepository<ModeleTache>
 */
class ModeleTacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ModeleTache::class);
    }






    public function findAllModeleTache(): array
    {
        return $this->createQueryBuilder('m')
            ->select('m')
            ->where('m.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteModeleTache(): int
    {
        return $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->where('m.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findAllForParamData(Request $request, array $searchFields = []): array
    {
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = strtoupper((string) $request->query->get('order_by', 'DESC'));
        $isDelete = $request->query->get('is_delete', 'false');
        $startDate = (string) $request->query->get('start_date');
        $endDate = (string) $request->query->get('end_date');
        $year = (string) $request->query->get('year');
        $date = (string) $request->query->get('date');

        if ($limit === 0) {
            $limit = null;
        }

        if ($startDate && !$this->isValidDateFormat($startDate)) {
            throw new BadRequestHttpException('Invalid start_date format');
        }
        if ($endDate && !$this->isValidDateFormat($endDate)) {
            throw new BadRequestHttpException('Invalid end_date format');
        }
        if ($date && !$this->isValidDateFormat($date)) {
            throw new BadRequestHttpException('Invalid date format');
        }

        $queryBuilder = $this->createQueryBuilder('m')
            ->select('m', 'COUNT(o.id) AS nbOnglet')
            ->leftJoin('m.onglets', 'o', 'WITH', 'o.isDelete = false')
            ->groupBy('m.id');

        // Recherche par mot-clé
        if ($search && $searchFields) {
            $orX = $queryBuilder->expr()->orX();
            foreach ($searchFields as $field) {
                $orX->add($queryBuilder->expr()->like("m.$field", ':search'));
            }
            $queryBuilder->andWhere($orX)
                        ->setParameter('search', "%$search%");
        }

        // Filtres par dates
        if ($startDate) {
            $queryBuilder->andWhere('m.createdAt >= :startDate')
                        ->setParameter('startDate', new \DateTime($startDate));
        }
        if ($endDate) {
            $queryBuilder->andWhere('m.createdAt <= :endDate')
                        ->setParameter('endDate', new \DateTime($endDate));
        }
        if ($date) {
            $queryBuilder->andWhere('m.createdAt BETWEEN :dateStart AND :dateEnd')
                        ->setParameter('dateStart', new \DateTime("$date 00:00:01"))
                        ->setParameter('dateEnd', new \DateTime("$date 23:59:59"));
        }
        if ($year) {
            $queryBuilder->andWhere('m.createdAt BETWEEN :startYear AND :endYear')
                        ->setParameter('startYear', new \DateTime("$year-01-01 00:00:00"))
                        ->setParameter('endYear', new \DateTime("$year-12-31 23:59:59"));
        }

        // Filtrage par isDelete
        if ($isDelete === 'false') {
            $queryBuilder->andWhere('m.isDelete = :isDelete')
                        ->setParameter('isDelete', false);
        } elseif ($isDelete === 'true') {
            $queryBuilder->andWhere('m.isDelete = :isDelete')
                        ->setParameter('isDelete', true);
        }

        // Récupération du total avant pagination
        $totalItems = count($queryBuilder->getQuery()->getResult());

        // Pagination
        if ($limit !== null) {
            $queryBuilder->setFirstResult(($page - 1) * $limit)
                        ->setMaxResults($limit);
        }

        // Ordre
        $queryBuilder->orderBy('m.createdAt', $orderBy);

        $results = $queryBuilder->getQuery()->getResult();

        // Construction d'une liste plus propre
        $data = [];
        foreach ($results as $result) {
            $modele = $result[0]; // ModeleTache
            $nbOnglet = (int) $result['nbOnglet'];

            $data[] = [
                'id' => $modele->getId(),
                'nomModele' => $modele->getNomModele(),
                'isDelete' => $modele->isDelete(),
                'createdAt' => $modele->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updatedAt' => $modele->getUpdatedAt()?->format('Y-m-d H:i:s'),
                'nbOnglet' => $nbOnglet,
            ];
        }

        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        return [
            'ModeleTache' => $data,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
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
        $queryBuilder = $this->createQueryBuilder('m')

           ->select('m')
           ->leftJoin('m.onglets', 'o')
           ->addSelect('o');

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("m.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('m.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('m.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('m.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('m.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('l.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('m.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('m.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('m.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('m.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        $formattedItems = [];

        foreach ($items as $modele) {
            $onglets = $modele->getOnglets()->map(function ($onglet) {
                return [
                    'id' => $onglet->getId(),
                    'name' => $onglet->getName(),
                    'type' => $onglet->getType(),
                    'champFormulaire' => $onglet->getChampFormulaire(),
                    // Ajoute ici les autres champs si nécessaire
                ];
            })->toArray();

            $formattedItems[] = [
                'id' => $modele->getId(),
                'nomModele' => $modele->getNomModele(),
                'createdAt' => $modele->getCreatedAt(),
                'updatedAt' => $modele->getUpdatedAt(),
                'onglets' => $onglets,
            ];
        }

        // return $data;
        return [
            'ModeleTache' => $formattedItems,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }




    //    /**
    //     * @return ModeleTache[] Returns an array of ModeleTache objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('m.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?ModeleTache
    //    {
    //        return $this->createQueryBuilder('m')
    //            ->andWhere('m.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
