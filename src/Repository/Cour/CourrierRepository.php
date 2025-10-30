<?php

namespace App\Repository\Cour;

use App\Entity\Core\Service;
use App\Entity\Cour\Courrier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Courrier>
 */
class CourrierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Courrier::class);
    }

    
/**
 * Compte le nombre de courriers pour une année et le service du créateur
 */
public function countCourriersForYearAndCreatorService(int $annee, ?Service $serviceCreateur): int
{
    $qb = $this->createQueryBuilder('c');
    
    // Créer les dates de début et fin d'année
    $debutAnnee = new \DateTimeImmutable("$annee-01-01 00:00:00");
    $finAnnee = new \DateTimeImmutable("$annee-12-31 23:59:59");
    
    $qb->select('COUNT(c.id)')
        ->leftJoin('c.idCreateur', 'createur')
        ->where('c.createdAt BETWEEN :debutAnnee AND :finAnnee')
        ->setParameter('debutAnnee', $debutAnnee)
        ->setParameter('finAnnee', $finAnnee);
    
    if ($serviceCreateur) {
        $qb->andWhere('createur.idService = :serviceCreateur')
           ->setParameter('serviceCreateur', $serviceCreateur);
    } else {
        $qb->andWhere('createur.idService IS NULL');
    }
    
    return (int) $qb->getQuery()->getSingleScalarResult();
}


//    /**
//     * @return Courrier[] Returns an array of Courrier objects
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

//    public function findOneBySomeField($value): ?Courrier
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
