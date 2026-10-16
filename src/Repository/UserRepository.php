<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Used to upgrade (rehash) the user's password automatically over time.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    public function recordFailedLogin(string $email): void
    {
        $table = $this->getEntityManager()->getClassMetadata(User::class)->getTableName();
        $quotedTable = $this->getEntityManager()->getConnection()->quoteIdentifier($table);

        $this->getEntityManager()->getConnection()->executeStatement(
            sprintf(
                'UPDATE %s
                SET login_locked = CASE WHEN failed_login_attempts >= :lock_threshold THEN 1 ELSE login_locked END,
                    failed_login_attempts = failed_login_attempts + 1
                WHERE email = :email AND login_locked = 0',
                $quotedTable,
            ),
            ['lock_threshold' => 5, 'email' => $email],
        );
    }

    /**
     * @return User[]
     */
    public function findAllWithTeams(): array
    {
        return $this->createQueryBuilder('user')
            ->leftJoin('user.teams', 'project')
            ->addSelect('project')
            ->orderBy('user.full_name', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return User[] Returns an array of User objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('u.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?User
//    {
//        return $this->createQueryBuilder('u')
//            ->andWhere('u.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
