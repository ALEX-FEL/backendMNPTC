<?php

namespace App\Repository\Forms;

use App\Entity\Core\User;
use App\Entity\Forms\ListeForms;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<ListeForms>
 */
class ListeFormsRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ListeForms::class);
    }

     

    public function findAllListeForms(): array
    {
        return $this->createQueryBuilder('lf')
            ->select('lf')
            ->where('lf.isDelete = :isDelete')
            ->setParameter('isDelete', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function countDeleteListeForms(): int
    {
        return $this->createQueryBuilder('lf')
            ->select('COUNT(lf.id)')
            ->where('lf.isDelete = :isDelete')
            ->setParameter('isDelete', true)
            ->getQuery()
            ->getSingleScalarResult();
    }

    

    public function getApprobateurs(ListeForms $ListeForms): array
    {
        // Récupère le JSON ou tableau des IDs de gestionnaires délégués
        $ApprobateursIds = $ListeForms->getApprobateurs();

        // Si c'est du JSON stocké en string :
        if (is_string($ApprobateursIds)) {
            $decoded = json_decode($ApprobateursIds, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $ApprobateursIds = $decoded;
            } else {
                return []; // En cas d'erreur de décodage JSON
            }
        }

        if (empty($ApprobateursIds) || !is_array($ApprobateursIds)) {
            return [];
        }

        // Récupérer les Users à partir des IDs
        return $this->getEntityManager()->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.id IN (:ids)')
            ->setParameter('ids', $ApprobateursIds)
            ->getQuery()
            ->getResult();
    }

    
    public function getValidateurs(ListeForms $ListeForms): array
    {
        // Récupère le JSON ou tableau des IDs de gestionnaires délégués
        $ValidateursIds = $ListeForms->getValidateurs();

        // Si c'est du JSON stocké en string :
        if (is_string($ValidateursIds)) {
            $decoded = json_decode($ValidateursIds, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $ValidateursIds = $decoded;
            } else {
                return []; // En cas d'erreur de décodage JSON
            }
        }

        if (empty($ValidateursIds) || !is_array($ValidateursIds)) {
            return [];
        }

        // Récupérer les Users à partir des IDs
        return $this->getEntityManager()->getRepository(User::class)
            ->createQueryBuilder('u')
            ->where('u.id IN (:ids)')
            ->setParameter('ids', $ValidateursIds)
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
        $projet = (int) $request->query->get('projet');  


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
        $queryBuilder = $this->createQueryBuilder('lf')

            ->select('lf', 'COUNT(cf.id) AS nbOnglet')
            ->leftJoin('lf.champForms', 'cf', 'WITH', 'cf.isDelete = false') 
            ->leftJoin('lf.projet', 'p') // Inclut tous les projet
            ->groupBy('lf.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("lf.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('lf.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('lf.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('lf.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('lf.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('lf.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        if ($projet) {
            $queryBuilder->andWhere('p.id = :projet')
                ->setParameter('projet', $projet);
        }
        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('lf.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('lf.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('lf.createdAt', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('lf.createdAt', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        $groupesWithMenbres = [];
        foreach ($items as $row) {
            $ListeForms = $row[0];
            $nbChamps = $row['nbOnglet'];
            $ListeAppro = $this->getApprobateurs($ListeForms); // ✔️ Correctement appelé

            $ApprobateursData = [];
            foreach ($ListeAppro as $Approbateurs) {
                $ApprobateursData[] = [
                    'id' => $Approbateurs->getId(),
                    'lastName' => $Approbateurs->getLastName(),
                ];
            }


            
            $listeValid = $this->getValidateurs($ListeForms); // ✔️ Correctement appelé

            $ValidateursData = [];
            foreach ($listeValid as $Validateurs) {
                $ValidateursData[] = [
                    'id' => $Validateurs->getId(),
                    'lastName' => $Validateurs->getLastName(),
                ];
            }

            $groupesWithMenbres[] = [
                'id' => $ListeForms->getId(),
                'name' => $ListeForms->getNom(),
                'description' => $ListeForms->getDescription(),
                'categorie' => $ListeForms->getCategorie(),
                'projet' => $ListeForms->getProjet(),
                'isDelete' => $ListeForms->getDelete(),
                'createdAt' => $ListeForms->getCreatedAt(),
                'updatedAt' => $ListeForms->getUpdatedAt(),
                'ApprobateursData' => $ApprobateursData,
                'ValidateursData' => $ValidateursData,
                'nbChamps' => $nbChamps,
            ];
        }

        // return $data;
        return [
            'ListeForms' => $groupesWithMenbres,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }






    //    /**
    //     * @return ListeForms[] Returns an array of ListeForms objects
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

    //    public function findOneBySomeField($value): ?ListeForms
    //    {
    //        return $this->createQueryBuilder('l')
    //            ->andWhere('l.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
