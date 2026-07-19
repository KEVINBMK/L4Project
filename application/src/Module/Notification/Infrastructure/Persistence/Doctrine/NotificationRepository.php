<?php

declare(strict_types=1);

namespace App\Module\Notification\Infrastructure\Persistence\Doctrine;

use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Organisation\Domain\Entity\User;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class NotificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Notification::class);
    }

    /**
     * @return array{items: list<Notification>, total: int, page: int, pages: int, perPage: int}
     */
    public function findPaginatedForUser(
        User|int $user,
        string $filter = 'all',
        int $page = 1,
        int $perPage = 10,
    ): array {
        $userId = $this->resolveUserId($user);
        $page = max(1, $page);
        $perPage = max(1, min(50, $perPage));

        $countQb = $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->andWhere('IDENTITY(n.destinataire) = :uid')
            ->setParameter('uid', $userId);
        $this->applyReadFilter($countQb, $filter);
        $total = (int) $countQb->getQuery()->getSingleScalarResult();

        $qb = $this->createQueryBuilder('n')
            ->addSelect('CASE WHEN n.lueLe IS NULL THEN 0 ELSE 1 END AS HIDDEN unreadFirst')
            ->leftJoin('n.document', 'd')->addSelect('d')
            ->leftJoin('n.tache', 't')->addSelect('t')
            ->andWhere('IDENTITY(n.destinataire) = :uid')
            ->setParameter('uid', $userId);
        $this->applyReadFilter($qb, $filter);

        $items = $qb
            ->orderBy('unreadFirst', 'ASC')
            ->addOrderBy('n.createdAt', 'DESC')
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage)
            ->getQuery()
            ->getResult();

        $pages = max(1, (int) ceil($total / $perPage));

        return [
            'items' => $items,
            'total' => $total,
            'page' => min($page, $pages),
            'pages' => $pages,
            'perPage' => $perPage,
        ];
    }

    public function countUnreadForUser(User|int $user): int
    {
        return (int) $this->createQueryBuilder('n')
            ->select('COUNT(n.id)')
            ->andWhere('IDENTITY(n.destinataire) = :uid')
            ->andWhere('n.lueLe IS NULL')
            ->setParameter('uid', $this->resolveUserId($user))
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @deprecated Utiliser countUnreadForUser() */
    public function countUnread(int $userId): int
    {
        return $this->countUnreadForUser($userId);
    }

    /** @return list<Notification> */
    public function findForUser(int $userId, int $limit = 50): array
    {
        return $this->findPaginatedForUser($userId, 'all', 1, $limit)['items'];
    }

    public function findOneForUserByPublicId(User|int $user, string $publicId): ?Notification
    {
        return $this->createQueryBuilder('n')
            ->leftJoin('n.document', 'd')->addSelect('d')
            ->leftJoin('n.tache', 't')->addSelect('t')
            ->andWhere('n.publicId = :publicId')
            ->andWhere('IDENTITY(n.destinataire) = :uid')
            ->setParameter('publicId', $publicId)
            ->setParameter('uid', $this->resolveUserId($user))
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function markAllReadForUser(User|int $user, ?DateTimeImmutable $readAt = null): int
    {
        return $this->createQueryBuilder('n')
            ->update()
            ->set('n.lueLe', ':readAt')
            ->andWhere('IDENTITY(n.destinataire) = :uid')
            ->andWhere('n.lueLe IS NULL')
            ->setParameter('readAt', $readAt ?? new DateTimeImmutable())
            ->setParameter('uid', $this->resolveUserId($user))
            ->getQuery()
            ->execute();
    }

    private function resolveUserId(User|int $user): int
    {
        if ($user instanceof User) {
            $id = $user->getId();
            if ($id === null) {
                throw new \InvalidArgumentException('L’utilisateur doit être persisté pour filtrer ses notifications.');
            }

            return $id;
        }

        return $user;
    }

    private function applyReadFilter(\Doctrine\ORM\QueryBuilder $qb, string $filter): void
    {
        $normalized = match ($filter) {
            'unread', 'non_lues', 'non-lues' => 'unread',
            'read', 'lues' => 'read',
            default => 'all',
        };

        if ($normalized === 'unread') {
            $qb->andWhere('n.lueLe IS NULL');
        } elseif ($normalized === 'read') {
            $qb->andWhere('n.lueLe IS NOT NULL');
        }
    }
}
