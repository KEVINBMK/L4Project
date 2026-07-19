<?php

declare(strict_types=1);

namespace App\Module\Tache\Infrastructure\Persistence\Doctrine;

use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
        $qb = $this->createQueryBuilder('t')
            ->leftJoin('t.document', 'd')->addSelect('d')
            ->leftJoin('d.bureauCourant', 'b')->addSelect('b')
            ->leftJoin('t.responsableOfficiel', 'r')->addSelect('r')
            ->leftJoin('t.executantReel', 'e')->addSelect('e')
            ->orderBy('t.updatedAt', 'DESC');

        if ($user->hasRoleCode('ROLE_ADMIN')) {
            return [];
        }
        if ($user->hasRoleCode('ROLE_DIRECTRICE') || $user->hasRoleCode('ROLE_CHEF_DIVISION')) {
            return $qb->getQuery()->getResult();
        }
        if ($user->hasRoleCode('ROLE_CHEF_BUREAU')) {
            $bureauId = $user->getBureau()?->getId();
            if ($bureauId === null) {
                return [];
            }

            return $qb->andWhere('b.id = :bureauId')->setParameter('bureauId', $bureauId)->getQuery()->getResult();
        }
        if ($user->getId() === null) {
            return [];
        }

        return $qb->andWhere('r.id = :uid OR e.id = :uid')->setParameter('uid', $user->getId())->getQuery()->getResult();
    }

    /** @return list<Tache> */
    public function findOverdue(DateTimeImmutable $now): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.echeance IS NOT NULL')
            ->andWhere('t.echeance < :now')
            ->andWhere('t.statut IN (:active)')
            ->setParameter('now', $now)
            ->setParameter('active', [
                TaskStatus::AFFECTEE->value,
                TaskStatus::EN_COURS->value,
                TaskStatus::EN_ATTENTE_VALIDATION->value,
                TaskStatus::EN_VALIDATION_BUREAU->value,
                TaskStatus::EN_VALIDATION_DIVISION->value,
                TaskStatus::EN_DECISION_DIRECTION->value,
            ])
            ->getQuery()->getResult();
    }
}
