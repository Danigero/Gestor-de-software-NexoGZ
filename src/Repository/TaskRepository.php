<?php

namespace App\Repository;

use App\Entity\Task;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * @return Task[]
     */
    public function findVisibleTo(User $user, ?string $status = null): array
    {
        $queryBuilder = $this->createQueryBuilder('task')
            ->leftJoin('task.project', 'project')
            ->leftJoin('project.users', 'teamMember')
            ->andWhere('(teamMember.id = :userId) OR (project.id IS NULL AND task.assigned_user = :user)')
            ->setParameter('userId', $user->getId())
            ->setParameter('user', $user)
            ->distinct()
            ->orderBy('task.id', 'ASC');

        if ($status !== null && $status !== '') {
            $queryBuilder->andWhere('task.status = :status')->setParameter('status', $status);
        }

        return $queryBuilder->getQuery()->getResult();
    }

//    /**
//     * @return Task[] Returns an array of Task objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('t.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Task
//    {
//        return $this->createQueryBuilder('t')
//            ->andWhere('t.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
