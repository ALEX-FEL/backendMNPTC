<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Livrable;
use App\Entity\Projet\LivrableOnglet;
use App\Entity\Projet\Onglet;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Onglet>
 */
class OngletRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Onglet::class);
    }

    


    public function findAllOnglet(): array
    {
        return $this->createQueryBuilder('o')
            ->select('o')
            ->where('o.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteOnglet(): int
    {
        return $this->createQueryBuilder('o')
            ->select('COUNT(o.id)')
            ->where('o.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }


    
    public function findAllForParamData(Request $request, array $searchFields = []): array
    {
        $modele = (int) $request->query->get('modele', null);
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = (string) $request->query->get('order_by', 'DESC');
        $isDelete = $request->query->get('is_delete', 'false');
        $startDate = (string) $request->query->get('start_date');
        $endDate = (string) $request->query->get('end_date');
        $year = (string) $request->query->get('year');
        $date = (string) $request->query->get('date');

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

        $queryBuilder = $this->createQueryBuilder('o')
            ->select('o')
            ->leftJoin('o.modele', 'm')
            ->groupBy('o.id');

        // Conditions de recherche
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("o.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Date range filters
        if ($startDate) {
            $queryBuilder->andWhere('o.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        if ($endDate) {
            $queryBuilder->andWhere('o.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        if ($date) {
            $queryBuilder->andWhere('o.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date . ' 00:00:01'));

            $queryBuilder->andWhere('o.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date . ' 23:59:59'));
        }

        // Filter by modele
        if ($modele) {
            $queryBuilder->andWhere('m.id = :modele')
                ->setParameter('modele', $modele);
        }


        // Filter by year
        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");
            $queryBuilder
                ->andWhere('o.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear);
        }

        // Filter by isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('o.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('o.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());

        // Fetching paginated items
        if ($limit !== null) {
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)
                ->setMaxResults($limit)
                ->orderBy('o.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        } else {
            $items = $queryBuilder
                ->orderBy('o.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        }

        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

       
        return [
            'Onglet' => $items,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        $livrableId = (int) $request->query->get('livrable', null);
        $modele = (int) $request->query->get('modele', null);
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = (string) $request->query->get('order_by', 'DESC');
        $isDelete = $request->query->get('is_delete', 'false');
        $startDate = (string) $request->query->get('start_date');
        $endDate = (string) $request->query->get('end_date');
        $year = (string) $request->query->get('year');
        $date = (string) $request->query->get('date');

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

        $queryBuilder = $this->createQueryBuilder('o')
            ->select('o')
            ->leftJoin('o.modele', 'm')
            ->groupBy('o.id');

        // Conditions de recherche
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("o.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Date range filters
        if ($startDate) {
            $queryBuilder->andWhere('o.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        if ($endDate) {
            $queryBuilder->andWhere('o.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        if ($date) {
            $queryBuilder->andWhere('o.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date . ' 00:00:01'));

            $queryBuilder->andWhere('o.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date . ' 23:59:59'));
        }

        // Filter by modele
        if ($modele) {
            $queryBuilder->andWhere('m.id = :modele')
                ->setParameter('modele', $modele);
        }

        // Filter by livrable
        if ($livrableId) {
            $queryBuilder->leftJoin('m.livrables', 'l')
                ->andWhere('l.id = :livrable')
                ->setParameter('livrable', $livrableId);
        }

        // Filter by year
        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");
            $queryBuilder
                ->andWhere('o.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear);
        }

        // Filter by isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('o.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('o.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());

        // Fetching paginated items
        if ($limit !== null) {
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)
                ->setMaxResults($limit)
                ->orderBy('o.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        } else {
            $items = $queryBuilder
                ->orderBy('o.createdAt', $orderBy)
                ->getQuery()
                ->getResult();
        }

        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // Chargement du livrable s’il y en a un
        $livrable = null;
        if ($livrableId) {
            $livrable = $this->getEntityManager()->getRepository(Livrable::class)->find($livrableId);
        }

        // Parcours de chaque Onglet
    foreach ($items as $onglet) {
        $valeurs = [];

        // Si un livrable est fourni, on récupère les valeurs associées au livrable
        if ($livrable) {
            $livrableOnglet = $this->getEntityManager()->getRepository(LivrableOnglet::class)
                ->findOneBy([
                    'idOnglet' => $onglet,
                    'idLivrable' => $livrable,
                    'isDelete' => false
                ]);

            if ($livrableOnglet) {
                $valeurs = $livrableOnglet->getValeurFormulaire() ?? [];
            }
        }

        // Charger les champs de formulaire de l'onglet
        $champs = $onglet->getChampFormulaire();

        if (is_string($champs)) {
            $champs = json_decode($champs, true);
        }

        if (!is_array($champs)) {
            $champs = [];
        }

        // Correspondance des valeurs avec les champs
        foreach ($champs as &$champ) {
            if (!is_array($champ)) continue;

            $champName = $champ['name'] ?? null;

            // On cherche la valeur correspondante dans 'valeurFormulaire' en fonction du champ
            $valeurTrouvee = null;

            foreach ($valeurs as $valeur) {
                if (isset($valeur['champ']) && $valeur['champ'] === $champName) {
                    $valeurTrouvee = $valeur['valeur'];
                    break; // On arrête la boucle dès qu'on a trouvé la valeur correspondante
                }
            }

            // Si on a trouvé une valeur, on l'associe au champ, sinon on met null
            $champ['valeur'] = $valeurTrouvee ?? null;
            // Si on a trouvé une valeur, on l'associe au champ, sinon on met null
            $champ['valeur'] = $valeurTrouvee ?? null;

            // Formatage spécifique pour certains types
            $type = $champ['type'] ?? null;
            $isMultiple = $champ['isMultiple'] ?? false;

            if (in_array($type, ['select', 'checkbox']) && (int)$isMultiple === 1) {
                if (is_string($champ['valeur']) && str_contains($champ['valeur'], ';')) {
                    $champ['valeur'] = array_map('trim', explode(';', $champ['valeur']));
                } elseif (is_string($champ['valeur'])) {
                    // Même une seule valeur, on la met dans un tableau
                    $champ['valeur'] = [$champ['valeur']];
                }
            }
        }

        // Mettre à jour le champ de formulaire de l'onglet avec les nouvelles valeurs
        $onglet->setChampFormulaire($champs);
    }


        return [
            'Onglet' => $items,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }






    //    /**
    //     * @return Onglet[] Returns an array of Onglet objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('o.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Onglet
    //    {
    //        return $this->createQueryBuilder('o')
    //            ->andWhere('o.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
