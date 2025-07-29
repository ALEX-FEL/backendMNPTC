<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Tache;
use App\Entity\Projet\liaisonListeTache;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<liaisonListeTache>
 */
class liaisonListeTacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, liaisonListeTache::class);
    }



    public function findAllLiaisonListeTache(): array
    {
        return $this->createQueryBuilder('ml')
            ->select('ml')
            ->where('ml.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteLiaisonListeTache(): int
    {
        return $this->createQueryBuilder('ml')
            ->select('COUNT(ml.id)')
            ->where('ml.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }


            public function findAllData(Request $request, array $searchFields = []): array
            {
                $livrable = $request->query->getInt('livrable', 0);
                $page = max($request->query->getInt('page', 1), 1);
                $limit = $request->query->getInt('limit', 10);
                $search = trim((string) $request->query->get('search', ''));
                $orderBy = strtoupper($request->query->get('order_by', 'DESC')) === 'ASC' ? 'ASC' : 'DESC';

                $queryBuilder = $this->createQueryBuilder('ml')
                    ->select('ml')
                    ->leftJoin('ml.modeleTache', 'm')
                    ->leftJoin('m.livrables', 'l')
                    ->andWhere('m.isDelete = :isDelete')
                    ->setParameter('isDelete', false)
                    ->groupBy('ml.id');

                // 🔍 Recherche texte sur les champs définis
                if ($search && $searchFields) {
                    $orX = $queryBuilder->expr()->orX();
                    foreach ($searchFields as $field) {
                        $orX->add("ml.$field LIKE :search");
                    }
                    $queryBuilder->andWhere($orX)->setParameter('search', "%$search%");
                }

                // 🎯 Filtre livrable
                if ($livrable) {
                    $queryBuilder
                        ->andWhere('l.id = :livrable')
                        ->setParameter('livrable', $livrable);
                }

                // Compte total (non paginé)
                $totalItems = count($queryBuilder->getQuery()->getResult());

                // 🔄 Pagination
                if ($limit > 0) {
                    $queryBuilder
                        ->setFirstResult(($page - 1) * $limit)
                        ->setMaxResults($limit);
                }

                $items = $queryBuilder
                    ->orderBy('ml.id', $orderBy)
                    ->getQuery()
                    ->getResult();


                    
// Étape 1 : récupérer les noms des tâches du livrable
$livrableTachesNoms = [];

if ($livrable) {
    $livrableTaches = $this->getEntityManager()->getRepository(Tache::class)
        ->createQueryBuilder('t')
        ->select('LOWER(t.nomTache) AS nomTache')
        ->where('t.livrable = :livrable')
        ->andWhere('t.isDelete = :tisDelete')
        ->setParameter('tisDelete', false)
        ->setParameter('livrable', $livrable)
        ->getQuery()
        ->getArrayResult();

    $livrableTachesNoms = array_column($livrableTaches, 'nomTache');
}

// Étape 2 : injecter dynamiquement "isChoose"
$itemsWithIsChoose = array_map(function ($liaison) use ($livrableTachesNoms) {
    $nomTache = strtolower($liaison->getListeTache()?->getNomTache() ?? '');

    return [
        'id' => $liaison->getId(),
        'modeleTache' => $liaison->getModeleTache(), // tu peux formater ici si besoin
        'listeTache' => $liaison->getListeTache(),
        'isChoose' => in_array($nomTache, $livrableTachesNoms),
    ];
}, $items);

                $totalPages = $limit > 0 ? (int) ceil($totalItems / $limit) : 1;

                return [
                    'liaisonListeTache' => $itemsWithIsChoose,
                    'total_items' => $totalItems,
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                ];
            }

    //    /**
    //     * @return liaisonListeTache[] Returns an array of liaisonListeTache objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('ml')
    //            ->andWhere('ml.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('ml.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?liaisonLiaisonListeTache
    //    {
    //        return $this->createQueryBuilder('ml')
    //            ->andWhere('ml.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
