<?php

declare(strict_types=1);

namespace App\Module\Organisation\Domain\Entity;

use App\Module\Organisation\Infrastructure\Persistence\Doctrine\PermissionRepository;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PermissionRepository::class)]
#[ORM\Table(name: 'permissions')]
#[ORM\UniqueConstraint(name: 'UNIQ_PERMISSION_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_PERMISSION_CODE', columns: ['code'])]
class Permission
{
    use EntityIdentityTrait;

    #[ORM\Column(length: 80)]
    private string $code;

    #[ORM\Column(length: 150)]
    private string $libelle;

    public function __construct(string $code = '', string $libelle = '')
    {
        $this->initializePublicId();
        $this->code = strtoupper(trim($code));
        $this->libelle = trim($libelle);
    }

    public function getCode(): string { return $this->code; }
    public function getLibelle(): string { return $this->libelle; }
    public function __toString(): string { return $this->libelle; }
}
