<?php

declare(strict_types=1);

namespace App\Module\Organisation\Infrastructure\Persistence\Doctrine;

use App\Module\Organisation\Domain\Entity\Permission;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class PermissionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Permission::class);
    }
}
