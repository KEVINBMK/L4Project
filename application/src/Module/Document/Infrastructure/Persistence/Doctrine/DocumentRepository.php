<?php

declare(strict_types=1);

namespace App\Module\Document\Infrastructure\Persistence\Doctrine;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
use App\Shared\Domain\Enum\DocumentStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

final class DocumentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Document::class);
    }

    public function findOneByPublicId(string $publicId): ?Document
    {
        return $this->findOneBy(['publicId' => $publicId]);
    }

    /** @return list<Document> */
    public function searchVisible(
        User $user,
        ?string $query = null,
        ?string $status = null,
        ?string $bureauPublicId = null,
        int $limit = 100,
    ): array {
        $qb = $this->visibleQueryBuilder($user)
            ->orderBy('d.createdAt', 'DESC')
            ->setMaxResults($limit);
        $this->applyReportFilters($qb, $status, $bureauPublicId, null, null, null, $query);

        return $qb->getQuery()->getResult();
    }

    /** @return list<Document> */
    public function search(?string $query, ?string $status, ?string $bureauPublicId, int $limit = 100): array
    {
        return $this->searchReport($status, $bureauPublicId, null, null, null, $limit, $query);
    }

    /**
     * @return list<Document>
     */
    public function searchReport(
        ?string $status,
        ?string $bureauPublicId,
        ?string $typeCode,
        ?\DateTimeInterface $from,
        ?\DateTimeInterface $to,
        int $limit = 100,
        ?string $query = null,
        ?User $viewer = null,
    ): array {
        $qb = $viewer
            ? $this->visibleQueryBuilder($viewer)
            : $this->createQueryBuilder('d')
                ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
                ->leftJoin('d.typeDocument', 't')->addSelect('t');

        $qb->orderBy('d.createdAt', 'DESC')->setMaxResults($limit);
        $this->applyReportFilters($qb, $status, $bureauPublicId, $typeCode, $from, $to, $query);

        return $qb->getQuery()->getResult();
    }

    /** @return array<string,int> */
    public function reportCounts(
        ?string $status,
        ?string $bureauPublicId,
        ?string $typeCode,
        ?\DateTimeInterface $from,
        ?\DateTimeInterface $to,
        ?User $viewer = null,
    ): array {
        $qb = $viewer
            ? $this->visibleQueryBuilder($viewer)
            : $this->createQueryBuilder('d')
                ->leftJoin('d.bureauCourant', 'b')
                ->leftJoin('d.typeDocument', 't');

        $qb->select('d.statutCourant AS statut, COUNT(DISTINCT d.id) AS total')
            ->groupBy('d.statutCourant');
        $this->applyReportFilters($qb, $status, $bureauPublicId, $typeCode, $from, $to, null);

        $counts = [];
        foreach ($qb->getQuery()->getArrayResult() as $row) {
            $statut = $row['statut'];
            $key = $statut instanceof \BackedEnum ? $statut->value : (string) $statut;
            $counts[$key] = (int) $row['total'];
        }

        return $counts;
    }

    /** @return array<string,int> */
    public function countsForUser(User $user): array
    {
        $qb = $this->visibleQueryBuilder($user)
            ->select('d.statutCourant AS statut, COUNT(DISTINCT d.id) AS total')
            ->groupBy('d.statutCourant');

        $counts = [];
        foreach ($qb->getQuery()->getArrayResult() as $row) {
            $statut = $row['statut'];
            $key = $statut instanceof \BackedEnum ? $statut->value : (string) $statut;
            $counts[$key] = (int) $row['total'];
        }

        return $counts;
    }

    /** @return list<Document> */
    public function latestForUser(User $user, int $limit = 8): array
    {
        return $this->visibleQueryBuilder($user)
            ->orderBy('d.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return list<Document> */
    public function receivedTodayForUser(User $user): array
    {
        return $this->visibleQueryBuilder($user)
            ->andWhere('d.dateReception = :today')
            ->setParameter('today', new \DateTimeImmutable('today'))
            ->orderBy('d.createdAt', 'DESC')
            ->setMaxResults(20)
            ->getQuery()->getResult();
    }

    public function countByStatusForUser(User $user, DocumentStatus $status): int
    {
        return (int) $this->visibleQueryBuilder($user)
            ->select('COUNT(DISTINCT d.id)')
            ->andWhere('d.statutCourant = :status')
            ->setParameter('status', $status)
            ->getQuery()->getSingleScalarResult();
    }

    /** @deprecated Use countsForUser */
    public function dashboardCounts(): array
    {
        $result = $this->createQueryBuilder('d')
            ->select('d.statutCourant AS statut, COUNT(d.id) AS total')
            ->groupBy('d.statutCourant')
            ->getQuery()->getArrayResult();

        $counts = [];
        foreach ($result as $row) {
            $statut = $row['statut'];
            $key = $statut instanceof \BackedEnum ? $statut->value : (string) $statut;
            $counts[$key] = (int) $row['total'];
        }

        return $counts;
    }

    /** @deprecated Use latestForUser */
    public function latest(int $limit = 8): array
    {
        return $this->createQueryBuilder('d')
            ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
            ->orderBy('d.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function visibleQueryBuilder(User $user): QueryBuilder
    {
        $qb = $this->createQueryBuilder('d')
            ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
            ->leftJoin('d.typeDocument', 't')->addSelect('t')
            ->leftJoin('d.creePar', 'creator')->addSelect('creator');

        if ($user->hasRoleCode('ROLE_ADMIN')) {
            return $qb->andWhere('1 = 0');
        }

        if ($user->hasRoleCode('ROLE_DIRECTRICE')
            || $user->hasRoleCode('ROLE_CHEF_DIVISION')
            || $user->hasRoleCode('ROLE_SECRETARIAT')
            || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION')
            || $user->hasRoleCode('ROLE_AUDITEUR')) {
            return $qb;
        }

        if ($user->hasRoleCode('ROLE_CHEF_BUREAU')) {
            $bureauId = $user->getBureau()?->getId();
            if ($bureauId === null) {
                return $qb->andWhere('1 = 0');
            }

            return $qb->andWhere('b.id = :visibilityBureau')->setParameter('visibilityBureau', $bureauId);
        }

        if ($user->hasRoleCode('ROLE_AGENT') && $user->getId() !== null) {
            return $qb
                ->leftJoin(Tache::class, 'visibilityTask', 'WITH', 'visibilityTask.document = d')
                ->leftJoin(HistoriqueAction::class, 'visibilityHistory', 'WITH', 'visibilityHistory.document = d')
                ->andWhere('creator.id = :visibilityUser OR IDENTITY(visibilityTask.responsableOfficiel) = :visibilityUser OR IDENTITY(visibilityTask.executantReel) = :visibilityUser OR IDENTITY(visibilityHistory.acteur) = :visibilityUser')
                ->setParameter('visibilityUser', $user->getId())
                ->distinct();
        }

        return $qb->andWhere('1 = 0');
    }

    private function applyReportFilters(
        QueryBuilder $qb,
        ?string $status,
        ?string $bureauPublicId,
        ?string $typeCode,
        ?\DateTimeInterface $from,
        ?\DateTimeInterface $to,
        ?string $query,
    ): void {
        if ($query) {
            $qb->andWhere('LOWER(d.reference) LIKE :q OR LOWER(d.designation) LIKE :q OR LOWER(d.provenance) LIKE :q')
               ->setParameter('q', '%'.mb_strtolower(trim($query)).'%');
        }
        if ($status && DocumentStatus::tryFrom($status)) {
            $qb->andWhere('d.statutCourant = :status')->setParameter('status', $status);
        }
        if ($bureauPublicId) {
            $qb->andWhere('b.publicId = :bureau')->setParameter('bureau', $bureauPublicId);
        }
        if ($typeCode) {
            $qb->andWhere('t.code = :type')->setParameter('type', strtoupper($typeCode));
        }
        if ($from) {
            $qb->andWhere('d.dateReception >= :from')->setParameter('from', $from);
        }
        if ($to) {
            $qb->andWhere('d.dateReception <= :to')->setParameter('to', $to);
        }
    }
}
