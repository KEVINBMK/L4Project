<?php

declare(strict_types=1);

namespace App\Module\Organisation\Domain\Entity;

use App\Module\Organisation\Infrastructure\Persistence\Doctrine\RoleRepository;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RoleRepository::class)]
#[ORM\Table(name: 'roles')]
#[ORM\UniqueConstraint(name: 'UNIQ_ROLE_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_ROLE_CODE', columns: ['code'])]
class Role
{
    use EntityIdentityTrait;

    #[ORM\Column(length: 60)]
    private string $code;

    #[ORM\Column(length: 120)]
    private string $libelle;

    #[ORM\Column(nullable: true)]
    private ?int $niveauValidation = null;

    /** @var Collection<int, Permission> */
    #[ORM\ManyToMany(targetEntity: Permission::class)]
    #[ORM\JoinTable(name: 'roles_permissions')]
    #[ORM\JoinColumn(name: 'role_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'permission_id', referencedColumnName: 'id')]
    private Collection $permissions;

    public function __construct(string $code = '', string $libelle = '', ?int $niveauValidation = null)
    {
        $this->initializePublicId();
        $this->code = strtoupper(trim($code));
        $this->libelle = trim($libelle);
        $this->niveauValidation = $niveauValidation;
        $this->permissions = new ArrayCollection();
    }

    public function getCode(): string { return $this->code; }
    public function getLibelle(): string { return $this->libelle; }
    public function getNiveauValidation(): ?int { return $this->niveauValidation; }
    /** @return Collection<int, Permission> */
    public function getPermissions(): Collection { return $this->permissions; }
    public function addPermission(Permission $permission): self { if (!$this->permissions->contains($permission)) { $this->permissions->add($permission); } return $this; }
    public function __toString(): string { return $this->libelle; }
}
