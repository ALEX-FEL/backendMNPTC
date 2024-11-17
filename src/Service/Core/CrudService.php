<?php

namespace App\Service\Core;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class CrudService
{
    private EntityManagerInterface $em;
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ) {
        $this->em = $em;
        $this->passwordHasher = $passwordHasher;
    }

    public function getEntity(string $entityClass, int $id): ?object
    {
        return $this->em->getRepository($entityClass)->find($id);
    }

    public function getCollectionEntity(string $entityClass, Request $request, array $searchFields = []): array
    {
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = $request->query->get('search', '');
        $startDate = $request->query->get('start_date');
        $endDate = $request->query->get('end_date');
        $userId = $request->query->get('user_id');
        $orderBy = $request->query->get('order_by', 'DESC');

        // Si limit est égal à 0, on supprime la pagination
        if ($limit === 0) {
            $limit = null; // Pas de limite
        }

        $queryBuilder = $this->em->getRepository($entityClass)->createQueryBuilder('e');

        // Recherche par mot-clé
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("e.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de création
        if ($startDate) {
            $queryBuilder->andWhere('e.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }
        if ($endDate) {
            $queryBuilder->andWhere('e.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par user_id
        if ($userId) {
            $queryBuilder->andWhere('e.user = :userId');
            $queryBuilder->setParameter('userId', $userId);
        }

        // Calcul du nombre total d'éléments
        $totalItems = (clone $queryBuilder)->select('COUNT(e.id)')->getQuery()->getSingleScalarResult();

        // Pagination et récupération des éléments
        if ($limit !== null) {
            // Appliquer la pagination si limit est défini
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)
                ->setMaxResults($limit)
                ->orderBy('e.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        } else {
            // Récupérer toutes les données sans pagination si limit est null
            $items = $queryBuilder
                ->orderBy('e.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        }

        // Calcul du nombre total de pages
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1; // Si pas de limite, on considère une seule page

        return [
            'items' => $items,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }

    public function postEntity(object $entity, array $data): object
    {
        $this->populateEntity($entity, $data);
        $this->em->persist($entity);
        $this->em->flush();
        return $entity;
    }

    public function patchEntity(object $entity, array $data): object
    {
        $this->populateEntity($entity, $data, true);
        $this->em->flush();
        return $entity;
    }

    public function deleteEntity(string $entityClass, int $id): bool
    {
        $entity = $this->em->getRepository($entityClass)->find($id);
        if (!$entity) {
            throw new \Exception("Entity not found.");
        }
        $this->em->remove($entity);
        $this->em->flush();
        return true;
    }

    private function populateEntity(object $entity, array $data, bool $isPatch = false): void
    {
        foreach ($data as $property => $value) {
            if ($property === 'password') {
                $value = $this->passwordHasher->hashPassword($entity, $value);
            }
            $setter = 'set' . ucfirst($property);
            if (method_exists($entity, $setter) && ($isPatch && $value !== null || !$isPatch)) {
                $entity->$setter($value);
            }
        }
    }
}
