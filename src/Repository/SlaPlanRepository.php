<?php

namespace App\Repository;

use App\Entity\SlaPlan;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SlaPlan>
 */
class SlaPlanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SlaPlan::class);
    }

    /**
     * @return SlaPlan[]
     */
    public function findVisibleTo(User $user): array
    {
        return $this->createQueryBuilder('slaPlan')
            ->innerJoin('slaPlan.project', 'project')
            ->innerJoin('project.users', 'teamMember')
            ->andWhere('teamMember.id = :userId')
            ->setParameter('userId', $user->getId())
            ->orderBy('slaPlan.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return SlaPlan[] Returns an array of SlaPlan objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('s.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?SlaPlan
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
