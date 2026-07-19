<?php

declare(strict_types=1);

namespace App\Module\Validation\Domain\Entity;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Validation\Infrastructure\Persistence\Doctrine\ValidationRepository;
use App\Shared\Domain\Enum\ValidationDecision;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ValidationRepository::class)]
#[ORM\Table(name: 'validations')]
#[ORM\UniqueConstraint(name: 'UNIQ_VALIDATION_PUBLIC_ID', columns: ['public_id'])]
#[ORM\Index(name: 'IDX_VALIDATION_DOCUMENT', columns: ['document_id'])]
#[ORM\Index(name: 'IDX_VALIDATION_USER', columns: ['validateur_id'])]
#[ORM\Index(name: 'idx_validation_document_niveau', columns: ['document_id', 'niveau'])]
class Validation
{
    use EntityIdentityTrait;

    #[ORM\ManyToOne(targetEntity: Document::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Document $document = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $validateur = null;

    #[ORM\Column]
    private int $niveau = 1;

    #[ORM\Column(length: 20, enumType: ValidationDecision::class)]
    private ValidationDecision $decision = ValidationDecision::VALIDEE;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $motif = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->initializePublicId();
        $this->createdAt = new DateTimeImmutable();
    }

    public function getDocument(): ?Document { return $this->document; }
    public function setDocument(Document $document): self { $this->document = $document; return $this; }
    public function getValidateur(): ?User { return $this->validateur; }
    public function setValidateur(User $user): self { $this->validateur = $user; return $this; }
    public function getNiveau(): int { return $this->niveau; }
    public function setNiveau(int $niveau): self { $this->niveau = $niveau; return $this; }
    public function getDecision(): ValidationDecision { return $this->decision; }
    public function setDecision(ValidationDecision $decision): self { $this->decision = $decision; return $this; }
    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $motif): self { $this->motif = $motif ? trim($motif) : null; return $this; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}
