<?php

namespace App\Repository;

use App\Entity\Vlan;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Vlan>
 */
class VlanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vlan::class);
    }

    public function CountByName():array
    {
        $qb= $this->createQueryBuilder('v')
        ->select('v.name,Count(v.id) as count')
        ->groupBy('v.name')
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

    public function CountByNamePercentage():array
    {
        $qb= $this->createQueryBuilder('v')
        ->select('v.name,Count(v.id) as count')
        ->groupBy('v.name')
        ->getQuery();
        $result =$qb->getArrayResult();
        $totalVlans = array_sum(array_column($result, 'count'));
        $stats = [];
        foreach($result as $row){
            $stats[] = [
                'name' => $row['name'],
                'percentage' => ($row['count'] / $totalVlans) * 100
            ];
        }
        return $stats;
    }
}
