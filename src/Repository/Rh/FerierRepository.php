<?php

namespace App\Repository\Rh;

use App\Entity\Rh\Ferier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

class FerierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ferier::class);
    }

    public function findAllData(Request $request, array $searchFields = []): array
    {
        $year = (int) $request->query->get('year', date('Y'));
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = (string) $request->query->get('order_by', 'ASC');
        $isDelete = $request->query->get('is_delete', 'false');

        if ($limit === 0) {
            $limit = null;
        }

        $queryBuilder = $this->createQueryBuilder('f')
            ->select('f')
            ->groupBy('f.id');

        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("f.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        if ($isDelete === 'false') {
            $queryBuilder->andWhere('f.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete === 'true') {
            $queryBuilder->andWhere('f.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($year) {
            $startDate = new \DateTimeImmutable($year . '-01-01');
            $endDate = new \DateTimeImmutable($year . '-12-31');
            $queryBuilder
                ->andWhere('f.date BETWEEN :startDate AND :endDate')
                ->setParameter('startDate', $startDate)
                ->setParameter('endDate', $endDate);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());

        if ($limit !== null) {
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)
                ->setMaxResults($limit)
                ->orderBy('f.id', $orderBy)
                ->getQuery()
                ->getResult();
        } else {
            $items = $queryBuilder
                ->orderBy('f.id', $orderBy)
                ->getQuery()
                ->getResult();
        }

        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        return [
            'Ferier' => $items,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }
}