<?php

declare(strict_types=1);

namespace App\Module\Document\Domain\Entity;

use App\Module\Document\Infrastructure\Persistence\Doctrine\TypeDocumentRepository;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TypeDocumentRepository::class)]
#[ORM\Table(name: 'types_documents')]
#[ORM\UniqueConstraint(name: 'UNIQ_TYPE_DOCUMENT_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_TYPE_DOCUMENT_CODE', columns: ['code'])]
class TypeDocument
{
    use EntityIdentityTrait;

    #[ORM\Column(length: 40)]
    private string $code;

    #[ORM\Column(length: 150)]
    private string $libelle;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(options: ['default' => true])]
    private bool $validationRequise = true;

    #[ORM\Column(options: ['default' => true])]
    private bool $actif = true;

    #[ORM\Column(options: ['default' => 0])]
    private int $ordreAffichage = 0;

    public function __construct(string $code = '', string $libelle = '', bool $validationRequise = true)
    {
        $this->initializePublicId();
        $this->code = strtoupper(trim($code));
        $this->libelle = trim($libelle);
        $this->validationRequise = $validationRequise;
    }

    public function getCode(): string { return $this->code; }
    public function setCode(string $code): self { $this->code = strtoupper(trim($code)); return $this; }
    public function getLibelle(): string { return $this->libelle; }
    public function setLibelle(string $libelle): self { $this->libelle = trim($libelle); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description ? trim($description) : null; return $this; }
    public function isValidationRequise(): bool { return $this->validationRequise; }
    public function setValidationRequise(bool $validationRequise): self { $this->validationRequise = $validationRequise; return $this; }
    public function isActif(): bool { return $this->actif; }
    public function setActif(bool $actif): self { $this->actif = $actif; return $this; }
    public function getOrdreAffichage(): int { return $this->ordreAffichage; }
    public function setOrdreAffichage(int $ordreAffichage): self { $this->ordreAffichage = $ordreAffichage; return $this; }
    public function __toString(): string { return $this->libelle; }
}
