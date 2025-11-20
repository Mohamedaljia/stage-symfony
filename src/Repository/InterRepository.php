<?php

namespace App\Repository;

use App\Entity\Inter;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Inter>
 */
class InterRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Inter::class);
    }

    public function CountByStatus():array
    {
        $qb= $this->createQueryBuilder('i')
        ->select('i.status,Count(i.id) as count')
        ->groupBy('i.status')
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
        $qb= $this->createQueryBuilder('i')
        ->select('i.status,Count(i.id) as count')
        ->groupBy('i.status')
        ->getQuery();
        $result =$qb->getArrayResult();
        $totalInterfaces = array_sum(array_column($result, 'count'));
        $stats = [];
        foreach($result as $row){
            $stats[] = [
                'name' => $row['status'] ?? 'Non défini',
                'percentage' => ($row['count'] / $totalInterfaces) * 100
            ];
        }
        return $stats;
    }
}
