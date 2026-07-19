<?php

declare(strict_types=1);

namespace App\Module\Validation\Infrastructure\Persistence\Doctrine;

use App\Module\Validation\Domain\Entity\Validation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class ValidationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Validation::class);
    }
}
