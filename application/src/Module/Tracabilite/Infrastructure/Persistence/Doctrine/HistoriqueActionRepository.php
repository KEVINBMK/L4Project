<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Infrastructure\Persistence\Doctrine;

use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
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
}
