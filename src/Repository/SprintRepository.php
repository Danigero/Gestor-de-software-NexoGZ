<?php

namespace App\Repository;

use App\Entity\Sprint;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Sprint>
 */
class SprintRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sprint::class);
    }

    /**
     * @return Sprint[]
     */
    public function findVisibleTo(User $user): array
    {
        return $this->createQueryBuilder('sprint')
            ->innerJoin('sprint.project', 'project')
            ->innerJoin('project.users', 'teamMember')
            ->andWhere('teamMember.id = :userId')
            ->setParameter('userId', $user->getId())
            ->orderBy('sprint.start_date', 'DESC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Sprint[] Returns an array of Sprint objects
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

//    public function findOneBySomeField($value): ?Sprint
//    {
//        return $this->createQueryBuilder('s')
//            ->andWhere('s.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
