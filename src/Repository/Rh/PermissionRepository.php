<?php

namespace App\Repository\Rh;

use App\Entity\Rh\Permission;
use App\Entity\Rh\ProgrammationConge;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

/**
 * @extends ServiceEntityRepository<Permission>
 */
class PermissionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Permission::class);
    }
 
    public function findAllData(Request $request, array $searchFields = []): array
    {
        // Récupération des paramètres
        $demandeur = (int) $request->query->get('demandeur', null);
        $year = (int) $request->query->get('year', date('Y'));
        $page = max((int) $request->query->get('page', 1), 1);
        $limit = (int) $request->query->get('limit', 10);
        $search = (string) $request->query->get('search');
        $orderBy = (string) $request->query->get('order_by', 'ASC');
        $isDelete = $request->query->get('is_delete', 'false');
    
        if ($limit === 0) {
            $limit = null;
        }
    
        $qb = $this->createQueryBuilder('p')
            ->select('p, u')
            ->leftJoin('p.demandeur', 'u')
            ->groupBy('p.id');
    
        if ($search && $searchFields) {
            $orX = $qb->expr()->orX();
            foreach ($searchFields as $field) {
                $orX->add($qb->expr()->like("p.$field", ':search'));
            }
            $qb->andWhere($orX)
               ->setParameter('search', "%$search%");
        }
    
        if ($isDelete === 'false') {
            $qb->andWhere('p.isDelete = false');
        } elseif ($isDelete === 'true') {
            $qb->andWhere('p.isDelete = true');
        }
    
        if ($demandeur) {
            $qb->andWhere('u.id = :demandeur')->setParameter('demandeur', $demandeur);
        }
    
        if ($year) {
            $startYear = new \DateTime("$year-01-01 00:00:00");
            $endYear = new \DateTime("$year-12-31 23:59:59");
            $qb->andWhere('p.dateDebut BETWEEN :startYear AND :endYear')
               ->setParameter('startYear', $startYear)
               ->setParameter('endYear', $endYear);
        }
    
        $totalItems = count($qb->getQuery()->getResult());
    
        if ($limit !== null) {
            $qb->setFirstResult(($page - 1) * $limit)
               ->setMaxResults($limit);
        }
        $qb->orderBy('p.id', $orderBy);
    
        $items = $qb->getQuery()->getResult();
        $results = [];
    
        foreach ($items as $item) {
            $data = [
                'id' => $item->getId(),
                'dateDebut' => $item->getDateDebut(),
                'dateFin' => $item->getDateFin(),
                'motif' => $item->getMotif(),
                'statut' => $item->getStatut(),
                'cible' => $item->getCible(),
                'commentaire' => $item->getCommentaire(),
                'justificatifStatut' => $item->getJustificatifStatut(),
                'typeDemande' => $item->getTypeDemande(),
                'demandeur' => $item->getDemandeur(),
                'personnelRemplacant' => $item->getPersonnelRemplacant(),
            ];
    
            $type = $item->getTypeDemande();
    
            if ($type === 'Permission') {
                $dateDebut = $item->getDateDebut();
                $dateFin = $item->getDateFin();
                $data['NbrJoursAbscence'] = ($dateDebut && $dateFin) ? $dateFin->diff($dateDebut)->days + 1 : 0;
            } elseif ($type === 'Congé') {
                $personnel = $item->getDemandeur();
                if ($personnel) {
                    $personnelId = $personnel->getId();
                    $programmationCongeRepo = $this->getEntityManager()->getRepository(ProgrammationConge::class);
                    $nbreJoursProgrammes = $programmationCongeRepo->getNbreJoursByPersonnelAndYear($personnelId, $year) ?? 18;
    
                    $startYear = new \DateTime("$year-01-01 00:00:00");
                    $endYear = new \DateTime("$year-12-31 23:59:59");
    
                    $totalJoursPris = 0;
                    $conges = $this->createQueryBuilder('c')
                        ->select('c')
                        ->leftJoin('c.demandeur', 'u')
                        ->andWhere('u.id = :personnelId')
                        ->andWhere('c.typeDemande = :typeConge')
                        ->andWhere('c.isDelete = false')
                        ->andWhere('c.dateDebut BETWEEN :startYear AND :endYear')
                        ->setParameter('personnelId', $personnelId)
                        ->setParameter('typeConge', 'Congé')
                        ->setParameter('startYear', $startYear)
                        ->setParameter('endYear', $endYear)
                        ->getQuery()
                        ->getResult();
    
                    foreach ($conges as $conge) {
                        $dDebut = $conge->getDateDebut();
                        $dFin = $conge->getDateFin();
                        if ($dDebut && $dFin) {
                            $totalJoursPris += $dFin->diff($dDebut)->days + 1;
                        }
                    }
    
                    $data['JoursRestant'] = max(0, $nbreJoursProgrammes - $totalJoursPris);
                } else {
                    $data['JoursRestant'] = null;
                }
            }
    
            $results[] = $data;
        }
    
        $totalPages = $limit !== null ? (int) ceil($totalItems / $limit) : 1;
    
        return [
            'Permission' => $results,
            'total_items' => $totalItems,
            'current_page' => $page,
            'total_pages' => $totalPages,
        ];
    }
    
    


    //    /**
    //     * @return Permission[] Returns an array of Permission objects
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

    //    public function findOneBySomeField($value): ?Permission
    //    {
    //        return $this->createQueryBuilder('p')
    //            ->andWhere('p.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
