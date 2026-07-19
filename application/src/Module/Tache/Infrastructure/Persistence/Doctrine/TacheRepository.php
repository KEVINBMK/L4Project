<?php

declare(strict_types=1);

namespace App\Module\Tache\Infrastructure\Persistence\Doctrine;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Application\Dto\TaskSearchCriteria;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

final class TacheRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Tache::class);
    }

    public function findOneByPublicId(string $publicId): ?Tache
    {
        return $this->findOneBy(['publicId' => $publicId]);
    }

    /** @return list<Tache> */
    public function findForUser(int $userId, bool $all = false): array
    {
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.document', 'd')->addSelect('d')
            ->leftJoin('t.responsableOfficiel', 'r')->addSelect('r')
            ->leftJoin('t.executantReel', 'e')->addSelect('e')
            ->orderBy('t.updatedAt', 'DESC');

        if (!$all) {
            $qb->andWhere('r.id = :uid OR e.id = :uid')->setParameter('uid', $userId);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * @return list<Tache>
     */
    public function findVisibleForUser(\App\Module\Organisation\Domain\Entity\User $user): array
    {
        return $this->visibleQueryBuilder($user)
            ->orderBy('t.updatedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function visibleQueryBuilder(User $user): QueryBuilder
    {
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.document', 'd')->addSelect('d')
            ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
            ->leftJoin('t.responsableOfficiel', 'r')->addSelect('r')
            ->leftJoin('t.executantReel', 'e')->addSelect('e');

        if ($user->hasRoleCode('ROLE_ADMIN')) {
            return $qb->andWhere('1 = 0');
        }
        if ($user->hasRoleCode('ROLE_DIRECTRICE') || $user->hasRoleCode('ROLE_CHEF_DIVISION')) {
            return $qb;
        }
        if ($user->hasRoleCode('ROLE_CHEF_BUREAU')) {
            $bureauId = $user->getBureau()?->getId();
            if ($bureauId === null) {
                return $qb->andWhere('1 = 0');
            }

            return $qb->andWhere('b.id = :visibilityBureau')->setParameter('visibilityBureau', $bureauId);
        }
        if ($user->getId() === null) {
            return $qb->andWhere('1 = 0');
        }

        return $qb->andWhere('r.id = :visibilityUser OR e.id = :visibilityUser')
            ->setParameter('visibilityUser', $user->getId());
    }

    /**
     * @return array{items: list<Tache>, total: int, page: int, pages: int, perPage: int}
     */
    public function searchAdvanced(User $user, TaskSearchCriteria $criteria): array
    {
        $qb = $this->visibleQueryBuilder($user);
        $this->applyAdvancedFilters($qb, $criteria);

        $total = (int) (clone $qb)
            ->select('COUNT(DISTINCT t.id)')
            ->resetDQLPart('orderBy')
            ->getQuery()
            ->getSingleScalarResult();

        $pages = max(1, (int) ceil($total / $criteria->perPage));
        $page = min($criteria->page, $pages);
        $items = $qb
            ->orderBy('t.updatedAt', 'DESC')
            ->setFirstResult(($page - 1) * $criteria->perPage)
            ->setMaxResults($criteria->perPage)
            ->getQuery()
            ->getResult();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $criteria->perPage,
        ];
    }

    /** @return list<array{statut: string, total: int}> */
    public function countByStatusForUser(User $user): array
    {
        $rows = $this->visibleQueryBuilder($user)
            ->select('t.statut AS statut, COUNT(DISTINCT t.id) AS total')
            ->groupBy('t.statut')
            ->getQuery()
            ->getArrayResult();

        return array_map(
            static fn (array $row): array => [
                'statut' => $row['statut'] instanceof \BackedEnum ? $row['statut']->value : (string) $row['statut'],
                'total' => (int) $row['total'],
            ],
            $rows,
        );
    }

    public function countOverdueForUser(User $user, DateTimeImmutable $now): int
    {
        return (int) $this->visibleQueryBuilder($user)
            ->select('COUNT(DISTINCT t.id)')
            ->andWhere('t.echeance IS NOT NULL AND t.echeance < :now')
            ->andWhere('t.statut IN (:active)')
            ->setParameter('now', $now)
            ->setParameter('active', TaskStatus::nonTerminalValues())
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<Tache> */
    public function findOverdueForUser(User $user, DateTimeImmutable $now, int $limit = 20): array
    {
        return $this->visibleQueryBuilder($user)
            ->andWhere('t.echeance IS NOT NULL AND t.echeance < :now')
            ->andWhere('t.statut IN (:active)')
            ->setParameter('now', $now)
            ->setParameter('active', TaskStatus::nonTerminalValues())
            ->orderBy('t.echeance', 'ASC')
            ->setMaxResults(max(1, $limit))
            ->getQuery()
            ->getResult();
    }

    /** @return list<Tache> */
    public function findOverdue(DateTimeImmutable $now): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.echeance IS NOT NULL')
            ->andWhere('t.echeance < :now')
            ->andWhere('t.statut IN (:active)')
            ->setParameter('now', $now)
            ->setParameter('active', TaskStatus::nonTerminalValues())
            ->getQuery()->getResult();
    }

    private function applyAdvancedFilters(QueryBuilder $qb, TaskSearchCriteria $criteria): void
    {
        if ($criteria->titre !== null) {
            $qb->andWhere('LOWER(t.titre) LIKE :titre')
                ->setParameter('titre', '%'.mb_strtolower($criteria->titre).'%');
        }
        if ($criteria->documentPublicId !== null) {
            $qb->andWhere('d.publicId = :document')->setParameter('document', $criteria->documentPublicId);
        }
        if ($criteria->documentReference !== null) {
            $qb->andWhere('LOWER(d.reference) LIKE :reference')
                ->setParameter('reference', '%'.mb_strtolower($criteria->documentReference).'%');
        }
        if (($statuses = $criteria->resolvedStatuses()) !== null) {
            $qb->andWhere('t.statut IN (:statuses)')
                ->setParameter('statuses', array_map(static fn (TaskStatus $status): string => $status->value, $statuses));
        }
        if (($priority = $criteria->resolvedPriority()) !== null) {
            $qb->andWhere('t.priorite = :priorite')->setParameter('priorite', $priority);
        }
        if ($criteria->bureauPublicId !== null) {
            $qb->andWhere('b.publicId = :bureau')->setParameter('bureau', $criteria->bureauPublicId);
        }
        if ($criteria->responsablePublicId !== null) {
            $qb->andWhere('r.publicId = :responsable')->setParameter('responsable', $criteria->responsablePublicId);
        }
        if ($criteria->executantPublicId !== null) {
            $qb->andWhere('e.publicId = :executant')->setParameter('executant', $criteria->executantPublicId);
        }
        if ($criteria->createurPublicId !== null) {
            $qb->leftJoin('t.createur', 'creator')
                ->andWhere('creator.publicId = :createur')
                ->setParameter('createur', $criteria->createurPublicId);
        }
        if ($criteria->echeanceMin !== null) {
            $qb->andWhere('t.echeance >= :echeanceMin')->setParameter('echeanceMin', $criteria->echeanceMin);
        }
        if ($criteria->echeanceMax !== null) {
            $qb->andWhere('t.echeance < :echeanceMax')->setParameter('echeanceMax', $criteria->echeanceMax->modify('+1 day'));
        }
        if ($criteria->enRetard) {
            $qb->andWhere('t.echeance IS NOT NULL AND t.echeance < :now')
                ->andWhere('t.statut IN (:nonTerminalStatuses)')
                ->setParameter('now', new DateTimeImmutable())
                ->setParameter('nonTerminalStatuses', TaskStatus::nonTerminalValues());
        }
    }
}
