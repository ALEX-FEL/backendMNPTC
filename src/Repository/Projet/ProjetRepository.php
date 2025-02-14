<?php

namespace App\Repository\Projet;

use App\Entity\Projet\Projet;
use App\Exception\InvalidArgumentException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Projet>
 */
class ProjetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Projet::class);
    }


    public function findAllProjet(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->andWhere('p.isActif = :isActif')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', false)
            ->setParameter('isActif', true)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }
    public function findAllDCAO(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isProjetDCAO = :isProjetDCAO')
            ->setParameter('isDelete', false)
            ->setParameter('isProjetDCAO', true)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }


    public function findclosed(): array
    {
        return $this->createQueryBuilder('p')
            ->select('p.id', 'p.name')
            ->where('p.isDelete = :isDelete')
            ->andWhere('p.isActif = :isActif')
            ->setParameter('isDelete', false)
            ->setParameter('isActif', false)
            ->getQuery()
            ->getResult(); // Retourne un tableau d'utilisateurs
    }

    public function countDeleteProjet(): int
    {
        return $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.isDelete = :is_delete')
            ->setParameter('is_delete', 1)
            ->getQuery()
            ->getSingleScalarResult();
    }


    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupère les paramètres de pagination et de filtrage depuis la requête
        $programme = (int) $request->query->get('programme', null);
        $typePrestation = (int) $request->query->get('typePrestation', null);
        $page = max((int) $request->query->get('page', 1), 1);  // Page actuelle (minimum 1)
        $limit = (int) $request->query->get('limit', 10);       // Nombre d'éléments par page
        $search = (string) $request->query->get('search');           // Recherche par mot-clé
        $orderBy = (string) $request->query->get('order_by', 'DESC');    // Tri (ASC ou DESC)
        $isDelete = $request->query->get('is_delete', 'false'); // Filtrage par suppression
        $isProjetDCAO = $request->query->get('is_dcao', 'false'); // Filtrage par suppression
        $isActif = $request->query->get('is_actif', 'true'); // Filtrage par suppression
        $startDate = (string) $request->query->get('start_date');        // Filtrage par date de début
        $endDate = (string) $request->query->get('end_date');            // Filtrage par date de fin
        $year = (string) $request->query->get('year', date('Y'));            // Filtrage par date de fin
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
        $queryBuilder = $this->createQueryBuilder('p')

            ->select('p')
            ->leftJoin('p.Programme', 'pg') // Inclut tous les comptesp
            ->leftJoin('p.typePrestation', 't') // Inclut tous les comptesp
            ->groupBy('p.id') // Regrouper par NumCpt (car pg'est l'identifiant de Compte)
        ;

        // Recherche par mot-clé sur les champs spécifiés
        if ($search && $searchFields) {
            foreach ($searchFields as $field) {
                $queryBuilder->orWhere("p.$field LIKE :search");
            }
            $queryBuilder->setParameter('search', "%$search%");
        }

        // Filtrage par date de début (start_date)
        if ($startDate) {
            $queryBuilder->andWhere('p.createdAt >= :startDate');
            $queryBuilder->setParameter('startDate', new \DateTime($startDate));
        }

        // Filtrage par date de fin (end_date)
        if ($endDate) {
            $queryBuilder->andWhere('p.createdAt <= :endDate');
            $queryBuilder->setParameter('endDate', new \DateTime($endDate));
        }

        // Filtrage par date (date)
        if ($date) {
            $date1 = $date . ' 00:00:01';
            $queryBuilder->andWhere('p.createdAt >= :date1');
            $queryBuilder->setParameter('date1', new \DateTime($date1));
            $date2 = $date . ' 23:59:59';
            $queryBuilder->andWhere('p.createdAt <= :date2');
            $queryBuilder->setParameter('date2', new \DateTime($date2));
        }


        if ($year) {

            $queryBuilder
                ->andWhere('pg.anneeFiscale = :anneeFiscale')
                ->setParameter('anneeFiscale', $year)
            ;
        }

        // Filtrage par isActif
        if ($isActif == 'false') {
            $queryBuilder->andWhere('p.isActif = :isActif')
                ->setParameter('isActif', false);
        } elseif ($isActif == 'true') {
            $queryBuilder->andWhere('p.isActif = :isActif')
                ->setParameter('isActif', true);
        }
        // Filtrage par isProjetDCAO
        if ($isProjetDCAO == 'false') {
            $queryBuilder->andWhere('p.isProjetDCAO = :isProjetDCAO')
                ->setParameter('isProjetDCAO', false);
        } elseif ($isProjetDCAO == 'true') {
            $queryBuilder->andWhere('p.isProjetDCAO = :isProjetDCAO')
                ->setParameter('isProjetDCAO', true);
        }


        // Filtrage par isDelete
        if ($isDelete == 'false') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', false);
        } elseif ($isDelete == 'true') {
            $queryBuilder->andWhere('p.isDelete = :isDelete')
                ->setParameter('isDelete', true);
        }

        if ($programme) {
            $queryBuilder->andWhere('pg.id = :programme')
                ->setParameter('programme', $programme);
        }

        if ($typePrestation) {
            $queryBuilder->andWhere('t.id = :typePrestation')
                ->setParameter('typePrestation', $typePrestation);
        }

        $totalItems = count($queryBuilder->getQuery()->getResult());



        // Gestion de la pagination
        if ($limit !== null) {
            // Récupération des éléments paginés
            $items = $queryBuilder
                ->setFirstResult(($page - 1) * $limit)  // Index de départ
                ->setMaxResults($limit)                 // Nombre maximum d'éléments
                ->orderBy('p.id', $orderBy)      // Tri par date de création
                ->getQuery()
                ->getResult()
            ;
        } else {
            // Récupération sans pagination (tous les éléments)
            $items = $queryBuilder
                ->orderBy('p.id', $orderBy)
                ->getQuery()
                ->getResult()
            ;
        }

        // Calcul du nombre total de pages (si la pagination est activée)
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;

        // return $data;
        return [
            'Projet' => $items,              // Les entités récupérées
            'total_items' => $totalItems,   // Les entités récupérées
            'current_page' => $page,        // Page actuelle
            'total_pages' => $totalPages,   // Nombre total de pages
        ];
    }






    public function findAllProjetbyType(Request $request): array
    {
        // Récupérer l'année depuis la requête, ou prendre l'année en cours par défaut
        $year = (int) $request->query->get('year', date('Y'));

        // Requête pour récupérer les projets associés au programme "PROGRAMME PRODUCTION"
        $programmeProductionQuery = $this->createQueryBuilder('p')
            ->select('p.id', 'p.name') // Sélectionner uniquement id et name
            ->leftJoin('p.Programme', 'pg') // Jointure avec Programme
            ->andWhere('p.isDelete = :isDelete')
            ->andWhere('pg.nomProgramme = :programmeProduction') // Filtrer par nom du programme
            ->setParameter('isDelete', false)
            ->setParameter('programmeProduction', 'PROGRAMME PRODUCTION') // Programme spécifique
            ->andWhere('pg.anneeFiscale = :anneeFiscale') // Filtrage par année fiscale
            ->setParameter('anneeFiscale', $year)
            ->orderBy('p.id', 'ASC'); // Tri des projets

        $programmeProductionItems = $programmeProductionQuery->getQuery()->getResult();

        // Requête pour récupérer les autres projets (ceux qui ne sont pas associés à "PROGRAMME PRODUCTION")
        $autresProgrammesQuery = $this->createQueryBuilder('p')
            ->select('p.id', 'p.name') // Sélectionner uniquement id et name
            ->leftJoin('p.Programme', 'pg') // Jointure avec Programme
            ->andWhere('p.isDelete = :isDelete')
            ->andWhere('pg.nomProgramme != :programmeProduction') // Filtrer pour exclure "PROGRAMME PRODUCTION"
            ->setParameter('isDelete', false)
            ->setParameter('programmeProduction', 'PROGRAMME PRODUCTION') // Programme à exclure
            ->andWhere('pg.anneeFiscale = :anneeFiscale') // Filtrage par année fiscale
            ->setParameter('anneeFiscale', $year)
            ->orderBy('p.id', 'ASC'); // Tri des projets

        $autresProgrammesItems = $autresProgrammesQuery->getQuery()->getResult();

        // Retourner les projets sous forme de tableau, séparés en deux catégories
        return [
            'programme_production' => $programmeProductionItems,
            'autres_programmes' => $autresProgrammesItems,
        ];
    }







    //    /**
    //     * @return Projet[] Returns an array of Projet objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('p.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Projet
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
