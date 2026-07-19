<?php

declare(strict_types=1);

namespace App\Module\Document\Infrastructure\Persistence\Doctrine;

use App\Module\Document\Application\Dto\DocumentSearchCriteria;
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

    /**
     * @return array{items: list<Document>, total: int, page: int, pages: int, perPage: int}
     */
    public function searchAdvanced(User $user, DocumentSearchCriteria $criteria): array
    {
        $qb = $this->visibleQueryBuilder($user);
        $this->applyAdvancedFilters($qb, $criteria);

        $total = (int) (clone $qb)
            ->select('COUNT(DISTINCT d.id)')
            ->resetDQLPart('orderBy')
            ->getQuery()
            ->getSingleScalarResult();

        $pages = max(1, (int) ceil($total / $criteria->perPage));
        $page = min($criteria->page, $pages);
        $items = $qb
            ->orderBy('d.createdAt', 'DESC')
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

    /** @return list<array{bureau: string, total: int}> */
    public function countByBureauForUser(User $user): array
    {
        $rows = $this->visibleQueryBuilder($user)
            ->select('b.nom AS bureau, COUNT(DISTINCT d.id) AS total')
            ->groupBy('b.id, b.nom')
            ->orderBy('b.nom', 'ASC')
            ->getQuery()
            ->getArrayResult();

        return array_map(
            static fn (array $row): array => ['bureau' => (string) $row['bureau'], 'total' => (int) $row['total']],
            $rows,
        );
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

    private function applyAdvancedFilters(QueryBuilder $qb, DocumentSearchCriteria $criteria): void
    {
        if (!$criteria->includeArchives && !in_array($criteria->quickFilter, ['archives', 'archives_seules'], true)) {
            $qb->andWhere('d.statutCourant != :archiveStatus')->setParameter('archiveStatus', DocumentStatus::ARCHIVE);
        }

        if ($criteria->reference !== null) {
            $qb->andWhere('LOWER(d.reference) LIKE :reference')
                ->setParameter('reference', '%'.mb_strtolower($criteria->reference).'%');
        }
        if ($criteria->objet !== null) {
            $qb->andWhere('LOWER(d.designation) LIKE :objet')
                ->setParameter('objet', '%'.mb_strtolower($criteria->objet).'%');
        }
        if ($criteria->query !== null) {
            $qb->andWhere('LOWER(d.reference) LIKE :query OR LOWER(d.designation) LIKE :query OR LOWER(d.provenance) LIKE :query OR LOWER(d.destination) LIKE :query')
                ->setParameter('query', '%'.mb_strtolower($criteria->query).'%');
        }
        if ($criteria->typeCode !== null) {
            $qb->andWhere('t.code = :typeCode')->setParameter('typeCode', strtoupper($criteria->typeCode));
        }
        if (($statuses = $criteria->resolvedStatuses()) !== null) {
            $qb->andWhere('d.statutCourant IN (:statuses)')
                ->setParameter('statuses', array_map(static fn (DocumentStatus $status): string => $status->value, $statuses));
        }
        if ($criteria->bureauOriginePublicId !== null) {
            $qb->leftJoin('d.bureauOrigine', 'bo')->addSelect('bo')
                ->andWhere('bo.publicId = :bureauOrigine')->setParameter('bureauOrigine', $criteria->bureauOriginePublicId);
        }
        if ($criteria->bureauCourantPublicId !== null) {
            $qb->andWhere('b.publicId = :bureauCourant')->setParameter('bureauCourant', $criteria->bureauCourantPublicId);
        }
        foreach (['provenance' => 'provenance', 'destination' => 'destination'] as $field => $property) {
            if ($criteria->{$field} !== null) {
                $qb->andWhere(sprintf('LOWER(d.%s) LIKE :%s', $property, $field))
                    ->setParameter($field, '%'.mb_strtolower($criteria->{$field}).'%');
            }
        }
        if (($confidentiality = $criteria->resolvedConfidentiality()) !== null) {
            $qb->andWhere('d.niveauConfidentialite = :confidentiality')->setParameter('confidentiality', $confidentiality);
        }
        if ($criteria->dateReceptionMin !== null) {
            $qb->andWhere('d.dateReception >= :dateReceptionMin')->setParameter('dateReceptionMin', $criteria->dateReceptionMin);
        }
        if ($criteria->dateReceptionMax !== null) {
            $qb->andWhere('d.dateReception <= :dateReceptionMax')->setParameter('dateReceptionMax', $criteria->dateReceptionMax);
        }
        if ($criteria->dateEnregistrement !== null) {
            $nextDay = $criteria->dateEnregistrement->modify('+1 day');
            $qb->andWhere('d.createdAt >= :dateEnregistrement AND d.createdAt < :dateEnregistrementEnd')
                ->setParameter('dateEnregistrement', $criteria->dateEnregistrement)
                ->setParameter('dateEnregistrementEnd', $nextDay);
        }
        if ($criteria->createurPublicId !== null) {
            $qb->andWhere('creator.publicId = :createur')->setParameter('createur', $criteria->createurPublicId);
        }
        if ($criteria->responsablePublicId !== null || $criteria->executantPublicId !== null) {
            $qb->leftJoin(Tache::class, 'filterTask', 'WITH', 'filterTask.document = d');
            if ($criteria->responsablePublicId !== null) {
                $qb->leftJoin('filterTask.responsableOfficiel', 'filterResponsable')
                    ->andWhere('filterResponsable.publicId = :responsable')
                    ->setParameter('responsable', $criteria->responsablePublicId);
            }
            if ($criteria->executantPublicId !== null) {
                $qb->leftJoin('filterTask.executantReel', 'filterExecutant')
                    ->andWhere('filterExecutant.publicId = :executant')
                    ->setParameter('executant', $criteria->executantPublicId);
            }
        }
    }
}
