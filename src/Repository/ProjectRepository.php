<?php

namespace App\Repository;

use App\Entity\Project;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Project>
 */
class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    /**
     * @return Project[]
     */
    public function findAllWithUsers(): array
    {
        return $this->createQueryBuilder('project')
            ->leftJoin('project.users', 'user')
            ->addSelect('user')
            ->orderBy('project.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Project[]
     */
    public function findVisibleTo(User $user): array
    {
        return $this->createQueryBuilder('project')
            ->innerJoin('project.users', 'teamMember')
            ->andWhere('teamMember.id = :userId')
            ->setParameter('userId', $user->getId())
            ->orderBy('project.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Project[]
     */
    public function findBySearch(string $search): array
    {
        $search = '%' . strtolower(trim($search)) . '%';

        return $this->createQueryBuilder('project')
            ->andWhere(
                'LOWER(project.name) LIKE :search'
                . ' OR LOWER(COALESCE(project.client, \'\')) LIKE :search'
                . ' OR LOWER(COALESCE(project.description, \'\')) LIKE :search'
                . ' OR LOWER(COALESCE(project.methodology, \'\')) LIKE :search'
                . ' OR LOWER(project.status) LIKE :search'
            )
            ->setParameter('search', $search)
            ->orderBy('project.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Project[]
     */
    public function findVisibleBySearch(string $search, User $user): array
    {
        $search = '%' . strtolower(trim($search)) . '%';

        return $this->createQueryBuilder('project')
            ->innerJoin('project.users', 'teamMember')
            ->andWhere('teamMember.id = :userId')
            ->andWhere(
                'LOWER(project.name) LIKE :search'
                . ' OR LOWER(COALESCE(project.client, \'\')) LIKE :search'
                . ' OR LOWER(COALESCE(project.description, \'\')) LIKE :search'
                . ' OR LOWER(COALESCE(project.methodology, \'\')) LIKE :search'
                . ' OR LOWER(project.status) LIKE :search'
            )
            ->setParameter('userId', $user->getId())
            ->setParameter('search', $search)
            ->orderBy('project.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Project[] Returns an array of Project objects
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

//    public function findOneBySomeField($value): ?Project
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
