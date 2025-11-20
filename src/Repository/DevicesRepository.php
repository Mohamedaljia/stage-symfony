<?php

namespace App\Repository;

use App\Entity\Devices;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Devices>
 */
class DevicesRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Devices::class);
    }
    public function CountByName():array
    {
        $qb= $this->createQueryBuilder('d')
        ->select('d.name,Count(d.id) as count')
        ->groupBy('d.name')
        ->getQuery();
        $result =$qb->getArrayResult();
        $stats = [];
        foreach($result as $row){
            $stats[] = [
                'name' => $row['name'],
                'count' => $row['count']
            ];
        }
        return $stats;
    }

    public function CountByStatus():array
    {
        $qb= $this->createQueryBuilder('d')
        ->select('d.status,Count(d.id) as count')
        ->groupBy('d.status')
        ->getQuery();
        $result =$qb->getArrayResult();
        $stats = [];
        foreach($result as $row){
            $stats[] = [
                'status' => $row['status'] ?? 'Non défini',
                'count' => $row['count']
            ];
        }
        return $stats;
    }

    public function CountByStatusPercentage():array
    {
        $qb= $this->createQueryBuilder('d')
        ->select('d.status,Count(d.id) as count')
        ->groupBy('d.status')
        ->getQuery();
        $result =$qb->getArrayResult();
        $totalDevices = array_sum(array_column($result, 'count'));
        $stats = [];
        foreach($result as $row){
            $stats[] = [
                'name' => $row['status'] ?? 'Non défini',
                'percentage' => ($row['count'] / $totalDevices) * 100
            ];
        }
        return $stats;
    }

//    /**
//     * @return Devices[] Returns an array of Devices objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('d.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Devices
//    {
//        return $this->createQueryBuilder('d')
//            ->andWhere('d.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
