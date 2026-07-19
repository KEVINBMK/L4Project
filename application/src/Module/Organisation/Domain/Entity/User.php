<?php

declare(strict_types=1);

namespace App\Module\Organisation\Domain\Entity;

use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use App\Shared\Infrastructure\Doctrine\Traits\TimestampableTrait;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'utilisateurs')]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_USER_EMAIL', columns: ['email'])]
#[ORM\Index(name: 'IDX_USER_BUREAU', columns: ['bureau_id'])]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity(fields: ['email'], message: 'Cette adresse électronique est déjà utilisée.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use EntityIdentityTrait;
    use TimestampableTrait;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    #[Assert\Email]
    private string $email = '';

    #[ORM\Column]
    private string $password = '';

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    private string $nom = '';

    #[ORM\Column(length: 80, nullable: true)]
    private ?string $postnom = null;

    #[ORM\Column(length: 80)]
    #[Assert\NotBlank]
    private string $prenom = '';

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $matricule = null;

    #[ORM\Column(length: 140, nullable: true)]
    private ?string $fonction = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $actif = true;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $derniereConnexion = null;

    #[ORM\ManyToOne(targetEntity: Bureau::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Bureau $bureau = null;

    /** @var Collection<int, Role> */
    #[ORM\ManyToMany(targetEntity: Role::class)]
    #[ORM\JoinTable(name: 'utilisateurs_roles')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id')]
    #[ORM\InverseJoinColumn(name: 'role_id', referencedColumnName: 'id')]
    private Collection $roleEntities;

    public function __construct()
    {
        $this->initializePublicId();
        $this->initializeTimestamps();
        $this->roleEntities = new ArrayCollection();
    }

    #[ORM\PrePersist]
    public function prePersist(): void
    {
        $this->initializePublicId();
        $this->initializeTimestamps();
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->touch();
    }

    public function getUserIdentifier(): string { return $this->email; }
    /** @return list<string> */
    public function getRoles(): array
    {
        $roles = array_map(static fn (Role $role): string => $role->getCode(), $this->roleEntities->toArray());
        $roles[] = 'ROLE_USER';
        return array_values(array_unique($roles));
    }
    public function eraseCredentials(): void {}
    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = strtolower(trim($email)); return $this; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = trim($nom); return $this; }
    public function getPostnom(): ?string { return $this->postnom; }
    public function setPostnom(?string $postnom): self { $this->postnom = $postnom ? trim($postnom) : null; return $this; }
    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): self { $this->prenom = trim($prenom); return $this; }
    public function getMatricule(): ?string { return $this->matricule; }
    public function setMatricule(?string $matricule): self { $this->matricule = $matricule ? trim($matricule) : null; return $this; }
    public function getNomComplet(): string
    {
        return trim(implode(' ', array_filter([$this->prenom, $this->postnom, $this->nom], static fn (?string $part): bool => $part !== null && $part !== '')));
    }
    public function getFonction(): ?string { return $this->fonction; }
    public function setFonction(?string $fonction): self { $this->fonction = $fonction ? trim($fonction) : null; return $this; }
    public function isActif(): bool { return $this->actif; }
    public function setActif(bool $actif): self { $this->actif = $actif; return $this; }
    public function getDerniereConnexion(): ?\DateTimeImmutable { return $this->derniereConnexion; }
    public function setDerniereConnexion(?\DateTimeImmutable $derniereConnexion): self { $this->derniereConnexion = $derniereConnexion; return $this; }
    public function markConnexion(): self { $this->derniereConnexion = new \DateTimeImmutable(); return $this; }
    public function getBureau(): ?Bureau { return $this->bureau; }
    public function setBureau(?Bureau $bureau): self { $this->bureau = $bureau; return $this; }
    /** @return Collection<int, Role> */
    public function getRoleEntities(): Collection { return $this->roleEntities; }
    public function addRoleEntity(Role $role): self { if (!$this->roleEntities->contains($role)) { $this->roleEntities->add($role); } return $this; }
    public function removeRoleEntity(Role $role): self { $this->roleEntities->removeElement($role); return $this; }
    public function hasRoleCode(string $code): bool { return \in_array($code, $this->getRoles(), true); }
    public function __toString(): string { return $this->getNomComplet(); }
}
