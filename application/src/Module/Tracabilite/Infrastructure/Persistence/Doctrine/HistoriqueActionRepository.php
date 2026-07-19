<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Infrastructure\Persistence\Doctrine;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
use App\Shared\Domain\Enum\EventType;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class HistoriqueActionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, HistoriqueAction::class);
    }

    /** @return list<HistoriqueAction> */
    public function findByDocumentPublicId(string $publicId): array
    {
        return $this->createQueryBuilder('h')
            ->join('h.document', 'd')
            ->leftJoin('h.acteur', 'a')->addSelect('a')
            ->leftJoin('h.tache', 't')->addSelect('t')
            ->andWhere('d.publicId = :publicId')
            ->setParameter('publicId', $publicId)
            ->orderBy('h.createdAt', 'DESC')
            ->getQuery()->getResult();
    }

    /**
     * Returns the average delay in hours for paired events of documents visible
     * to the viewer. Pairing is performed in PHP to preserve visibility rules
     * across all supported database engines.
     */
    public function averageDelayHours(
        User $viewer,
        EventType $from,
        EventType $to,
        ?DateTimeImmutable $start = null,
        ?DateTimeImmutable $end = null,
    ): ?float {
        $events = $this->createQueryBuilder('h')
            ->join('h.document', 'd')->addSelect('d')
            ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
            ->leftJoin('d.creePar', 'creator')->addSelect('creator')
            ->leftJoin('h.tache', 't')->addSelect('t')
            ->andWhere('h.typeEvenement IN (:types)')
            ->setParameter('types', [$from, $to])
            ->orderBy('h.createdAt', 'ASC')
            ->getQuery()->getResult();

        $starts = [];
        $delays = [];
        foreach ($events as $event) {
            $document = $event->getDocument();
            if ($document === null || !$this->isVisibleTo($viewer, $document)) {
                continue;
            }
            if ($start !== null && $event->getCreatedAt() < $start) {
                continue;
            }
            if ($end !== null && $event->getCreatedAt() > $end) {
                continue;
            }
            $documentId = $document->getId();
            if ($documentId === null) {
                continue;
            }
            if ($event->getTypeEvenement() === $from) {
                $starts[$documentId] ??= $event->getCreatedAt();
                continue;
            }
            if ($event->getTypeEvenement() === $to && isset($starts[$documentId])) {
                $delays[] = max(0, ($event->getCreatedAt()->getTimestamp() - $starts[$documentId]->getTimestamp()) / 3600);
                unset($starts[$documentId]);
            }
        }

        return $delays === [] ? null : array_sum($delays) / count($delays);
    }

    private function isVisibleTo(User $viewer, \App\Module\Document\Domain\Entity\Document $document): bool
    {
        if ($viewer->hasRoleCode('ROLE_ADMIN')) {
            return false;
        }
        if ($viewer->hasRoleCode('ROLE_DIRECTRICE') || $viewer->hasRoleCode('ROLE_CHEF_DIVISION')
            || $viewer->hasRoleCode('ROLE_SECRETARIAT') || $viewer->hasRoleCode('ROLE_SECRETAIRE_DIRECTION')
            || $viewer->hasRoleCode('ROLE_AUDITEUR')) {
            return true;
        }
        if ($viewer->hasRoleCode('ROLE_CHEF_BUREAU')) {
            return $viewer->getBureau()?->getId() === $document->getBureauCourant()?->getId();
        }
        if (!$viewer->hasRoleCode('ROLE_AGENT')) {
            return false;
        }

        if ($document->getCreePar()?->getId() === $viewer->getId()) {
            return true;
        }

        return (int) $this->createQueryBuilder('linked')
                ->select('COUNT(linked.id)')
                ->andWhere('linked.document = :document')
                ->andWhere('linked.acteur = :viewer')
                ->setParameter('document', $document)
                ->setParameter('viewer', $viewer)
                ->getQuery()->getSingleScalarResult() > 0;
    }
}
