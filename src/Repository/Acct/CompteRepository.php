<?php

namespace App\Repository\Acct;

use App\Entity\Acct\Compte;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;
use App\Exception\InvalidArgumentException;

/**
 * @extends ServiceEntityRepository<Compte>
 */
class CompteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Compte::class);
    }
    public function countDeleteCompte(): int
    {
        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id)')
            ->where('c.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }
    public function findlastID($IdCompte): int
    {
        $lastID = $this->createQueryBuilder('c')
            ->select('c.lastID')
            ->where('c.id = :compte_id')
            ->setParameter('compte_id', $IdCompte)
            ->getQuery()
            ->getSingleScalarResult();

        return $lastID !== null ? (int) $lastID : 0; // Retourne 0 si la valeur est null
    }

    public function findID($NumCompte): int
    {
        $lastID = $this->createQueryBuilder('c')
            ->select('c.id')
            ->where('c.codeCpt = :NumCompte')
            ->setParameter('NumCompte', $NumCompte)
            ->getQuery()
            ->getSingleScalarResult();

        return $lastID !== null ? (int) $lastID : 0; // Retourne 0 si la valeur est null
    }

    public function findCodeCompte($IdCompte): int
    {
        return $this->createQueryBuilder('c')
            ->select('c.codeCpt')
            ->where('c.id = :compte_id')
            ->setParameter('compte_id', $IdCompte)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findAchat($classe): array
    {
        // Si la classe est 7, on prend aussi 5
        $classesRecherchees = ($classe == 7) ? [5, 7] : [$classe];
        $classesRecherchees = ($classe == 2) ? [1, 2] : [$classe];

        return $this->createQueryBuilder('c')
            ->select('c.id', 'COALESCE(c.codeCpt, \'N/A\') as codeCpt', 'COALESCE(c.libelleCpt, \'N/A\') as libelleCpt')
            ->where('c.isDelete = :is_delete')
            ->andWhere('c.classe IN (:classes)') // Utilisation de IN pour plusieurs valeurs
            ->setParameter('is_delete', false)
            ->setParameter('classes', $classesRecherchees) // Passer un tableau
            ->getQuery()
            ->getResult();
    }

    public function findCaisse(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c')
            ->andwhere('c.codeCpt LIKE :code')  // Condition LIKE
            ->orWhere('c.codeCpt = :caisse') // Condition OR
            ->orWhere('c.codeCpt = :CDCE') // Condition OR
            ->orWhere('c.codeCpt = :PCA') // Condition OR
            ->orWhere('c.codeCpt = :DETTE') // Condition OR
            ->setParameter('code', '521%')   // Paramètre sécurisé
            ->setParameter('caisse', 571000) // Paramètre sécurisé
            ->setParameter('CDCE', 275601) // Paramètre sécurisé
            ->setParameter('PCA', 455000) // Paramètre sécurisé
            ->setParameter('DETTE', 162000) // Paramètre sécurisé
            ->getQuery()
            ->getResult();
    }

    public function findAllComptesWithNumberOfUsers(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c')
            ->leftJoin('c.userComptes', 'uc') // Inclut tous les comptes
            ->groupBy('c.id') // Regrouper par NumCpt (car c'est l'identifiant de Compte)
            ->getQuery()
            ->getResult();
    }

    public function findAllComptesTiersWithNumberOfUsers($comptelook): array
    {
        // Définition des comptes selon le type
        if ($comptelook == "Fournisseurs") {
            $idcomptelook = [401000, 402000, 403000];
        } elseif ($comptelook == "Clients") {
            $idcomptelook = [411000];
        } elseif ($comptelook == "Personnels") {
            $idcomptelook = [422000];
        } else {
            $idcomptelook = []; // Valeur par défaut si aucun type ne correspond
        }

        // Création du QueryBuilder
        $queryBuilder = $this->createQueryBuilder('c')
            ->select('c', 'COALESCE(SUM(CASE WHEN u.isDelete = :user_is_delete THEN 1 ELSE 0 END), 0) as nbrUsers')
            ->leftJoin('c.userComptes', 'uc') // Inclut tous les comptes
            ->leftJoin('uc.user', 'u') // Jointure avec la table des utilisateurs
            ->setParameter('user_is_delete', false) // Filtre sur les utilisateurs non supprimés
            ->groupBy('c.id') // Regrouper par ID de compte
            ->andWhere('c.classe = :classe')
            ->setParameter('classe', 4);

        // Ajout de la condition sur `codeCpt` uniquement si `$idcomptelook` n'est pas vide
        if (!empty($idcomptelook)) {
            $queryBuilder->andWhere('c.codeCpt IN (:comptelook)')
                ->setParameter('comptelook', $idcomptelook);
        }

        return $queryBuilder->getQuery()->getResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $classe = (int) $request->query->get('classe', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'ASC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year');            // Filtrage par date de fin
        $date = (string) $request->query->get('date');            // Filtrage par date
        $isVerified = $request->query->get('is_verified', 'true'); // Filtrage par suppression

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

        $queryBuilder = $this->createQueryBuilder('c')

            ->select('c', 'COALESCE(SUM(CASE WHEN u.isDelete = :user_is_delete THEN 1 ELSE 0 END), 0) as nbrUsers')
            ->leftJoin('c.userComptes', 'uc') // Inclut tous les comptes
            ->leftJoin('uc.user', 'u') // Jointure avec la table des utilisateurs
            ->setParameter('user_is_delete', false) // Filtre sur les utilisateurs non supprimés
            ->groupBy('c.id') // Regrouper par NumCpt (car c'est l'identifiant de Compte)

            // ->select('c')
            // ->addSelect('COALESCE(SUM(CASE WHEN u.isDelete = :user_is_delete THEN 1 ELSE 0 END), 0) as nbrUsers')
            // ->leftJoin('c.userComptes', 'uc') // Jointure avec userComptes
            // ->leftJoin('uc.user', 'u') // Jointure avec la table user
            // ->groupBy('c.id') // Regrouper par entité c
            // ->setParameter('user_is_delete', false); // Filtre sur les utilisateurs non supprimés


            // ->andWhere('c.id = :compteId')
            // ->setParameter('tierId', $compteId)
            // ->getQuery()
            // ->getResult()
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("c.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('c.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('c.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('c.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('c.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }

        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");

            $queryBuilder
                ->andWhere('c.createdAt BETWEEN :startYear AND :endYear')
                ->setParameter('startYear', $startYear)
                ->setParameter('endYear', $endYear)
            ;
        }

        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('c.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('c.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }


        if ($classe) {
            $queryBuilder->andWhere('c.classe = :classe')
                ->setParameter('classe', $classe);
        }

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        //$totalItems = (clone $queryBuilder)->select('COUNT(c.id)')->getQuery()->getSingleScalarResult();
        // Clonage du QueryBuilder principal pour conserver les mêmes conditions

        // Clonage du QueryBuilder pour calculer le nombre total d'éléments sans pagination
        // $totalItems = (clone $queryBuilder)->select('COUNT(c.id)')->getQuery()->getSingleScalarResult();
        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('c.classe', 'ASC')      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('c.classe', 'ASC')
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'compteTier' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }


    //    /**
    //     * @return Compte[] Returns an array of Compte objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Compte
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
