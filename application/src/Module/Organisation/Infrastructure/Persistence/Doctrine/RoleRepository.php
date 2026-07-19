<?php

declare(strict_types=1);

namespace App\Module\Organisation\Infrastructure\Persistence\Doctrine;

use App\Module\Organisation\Domain\Entity\Role;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class RoleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Role::class);
    }
}
