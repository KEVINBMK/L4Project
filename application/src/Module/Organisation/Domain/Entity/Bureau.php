<?php

declare(strict_types=1);

namespace App\Module\Organisation\Domain\Entity;

use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use App\Shared\Infrastructure\Doctrine\Traits\TimestampableTrait;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: BureauRepository::class)]
#[ORM\Table(name: 'bureaux')]
#[ORM\UniqueConstraint(name: 'UNIQ_BUREAU_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_BUREAU_CODE', columns: ['code'])]
#[ORM\HasLifecycleCallbacks]
class Bureau
{
    use EntityIdentityTrait;
    use TimestampableTrait;

    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $code;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    private string $nom;

    #[ORM\Column(options: ['default' => true])]
    private bool $actif = true;

    public function __construct(string $code = '', string $nom = '')
    {
        $this->initializePublicId();
        $this->initializeTimestamps();
        $this->code = strtoupper(trim($code));
        $this->nom = trim($nom);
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

    public function getCode(): string { return $this->code; }
    public function setCode(string $code): self { $this->code = strtoupper(trim($code)); return $this; }
    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): self { $this->nom = trim($nom); return $this; }
    public function isActif(): bool { return $this->actif; }
    public function setActif(bool $actif): self { $this->actif = $actif; return $this; }
    public function __toString(): string { return $this->nom; }
}
