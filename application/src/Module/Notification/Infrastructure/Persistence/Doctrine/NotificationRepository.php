<?php

declare(strict_types=1);

namespace App\Module\Notification\Infrastructure\Persistence\Doctrine;

use App\Module\Notification\Domain\Entity\Notification;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    /** @return list<Notification> */
    public function findForUser(int $userId, int $limit = 50): array
    {
        return $this->createQueryBuilder('n')
            ->join('n.destinataire', 'u')
            ->andWhere('u.id = :uid')
            ->setParameter('uid', $userId)
            ->orderBy('n.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function countUnread(int $userId): int
    {
        return (int) $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->join('n.destinataire', 'u')
            ->andWhere('u.id = :uid')
            ->andWhere('n.lueLe IS NULL')
            ->setParameter('uid', $userId)
            ->getQuery()->getSingleScalarResult();
    }
}
