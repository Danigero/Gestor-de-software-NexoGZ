<?php

namespace App\Repository;

use App\Entity\Requirement;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Requirement>
 */
class RequirementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Requirement::class);
    }

    /**
     * @return Requirement[]
     */
    public function findVisibleTo(User $user): array
    {
        return $this->createQueryBuilder('requirement')
            ->innerJoin('requirement.project', 'project')
            ->innerJoin('project.users', 'teamMember')
            ->andWhere('teamMember.id = :userId')
            ->setParameter('userId', $user->getId())
            ->orderBy('requirement.id', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return array{total: int, with_tasks: int, projects: int}
     */
    public function getScopeSummary(User $user): array
    {
        $queryBuilder = $this->createQueryBuilder('requirement')
            ->select('COUNT(DISTINCT requirement.id) AS total')
            ->addSelect('COUNT(DISTINCT CASE WHEN task.id IS NOT NULL THEN requirement.id ELSE NULL END) AS with_tasks')
            ->addSelect('COUNT(DISTINCT project.id) AS projects')
            ->innerJoin('requirement.project', 'project')
            ->leftJoin('requirement.tasks', 'task');

        if ($user->getPrimaryRole() === User::ROLE_USER) {
            $queryBuilder
                ->innerJoin('project.users', 'teamMember')
                ->andWhere('teamMember.id = :userId')
                ->setParameter('userId', $user->getId());
        }

        $summary = $queryBuilder->getQuery()->getSingleResult();
        $total = (int) $summary['total'];

        return [
            'total' => $total,
            'with_tasks' => (int) $summary['with_tasks'],
            'projects' => (int) $summary['projects'],
        ];
    }

//    /**
//     * @return Requirement[] Returns an array of Requirement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Requirement
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
