<?php

declare(strict_types=1);

namespace App\Module\Organisation\Infrastructure\Persistence\Doctrine;

use App\Module\Organisation\Domain\Entity\Bureau;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class BureauRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Bureau::class);
    }

    public function findOneByPublicId(string $publicId): ?Bureau
    {
        return $this->findOneBy(['publicId' => $publicId]);
    }
}
