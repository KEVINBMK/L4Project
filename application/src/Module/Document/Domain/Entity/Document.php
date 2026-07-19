<?php

declare(strict_types=1);

namespace App\Module\Document\Domain\Entity;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\User;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use App\Shared\Infrastructure\Doctrine\Traits\TimestampableTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DocumentRepository::class)]
#[ORM\Table(name: 'documents')]
#[ORM\UniqueConstraint(name: 'UNIQ_DOCUMENT_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_DOCUMENT_REFERENCE', columns: ['reference'])]
#[ORM\Index(name: 'IDX_DOCUMENT_TYPE', columns: ['type_document_id'])]
#[ORM\Index(name: 'IDX_DOCUMENT_BUREAU', columns: ['bureau_courant_id'])]
#[ORM\Index(name: 'IDX_DOCUMENT_CREATOR', columns: ['cree_par_id'])]
#[ORM\Index(name: 'idx_document_statut', columns: ['statut_courant'])]
#[ORM\HasLifecycleCallbacks]
class Document
{
    use EntityIdentityTrait;
    use TimestampableTrait;

    #[ORM\Column(length: 60)]
    private string $reference = '';

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private string $designation = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    private string $provenance = '';

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank]
    private string $destination = '';

    #[ORM\Column(type: 'date_immutable')]
    private DateTimeImmutable $dateReception;

    #[ORM\ManyToOne(targetEntity: TypeDocument::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?TypeDocument $typeDocument = null;

    #[ORM\ManyToOne(targetEntity: Bureau::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?Bureau $bureauCourant = null;

    #[ORM\ManyToOne(targetEntity: Bureau::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Bureau $bureauOrigine = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $creePar = null;

    #[ORM\Column(length: 40, enumType: DocumentStatus::class)]
    private DocumentStatus $statutCourant = DocumentStatus::ENREGISTRE;

    #[ORM\Column(length: 20, enumType: \App\Shared\Domain\Enum\ConfidentialityLevel::class, options: ['default' => 'INTERNE'])]
    private \App\Shared\Domain\Enum\ConfidentialityLevel $niveauConfidentialite = \App\Shared\Domain\Enum\ConfidentialityLevel::INTERNE;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(length: 40, enumType: DocumentStatus::class, nullable: true)]
    private ?DocumentStatus $statutAvantBlocage = null;

    #[ORM\Column(options: ['default' => 0])]
    private int $niveauValidation = 0;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $clotureLe = null;

    public function __construct()
    {
        $this->initializePublicId();
        $this->initializeTimestamps();
        $this->dateReception = new DateTimeImmutable('today');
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

    public function getReference(): string { return $this->reference; }
    public function setReference(string $reference): self { $this->reference = strtoupper(trim($reference)); return $this; }
    public function getDesignation(): string { return $this->designation; }
    public function setDesignation(string $designation): self { $this->designation = trim($designation); return $this; }
    public function getProvenance(): string { return $this->provenance; }
    public function setProvenance(string $provenance): self { $this->provenance = trim($provenance); return $this; }
    public function getDestination(): string { return $this->destination; }
    public function setDestination(string $destination): self { $this->destination = trim($destination); return $this; }
    public function getDateReception(): DateTimeImmutable { return $this->dateReception; }
    public function setDateReception(DateTimeImmutable $dateReception): self { $this->dateReception = $dateReception; return $this; }
    public function getTypeDocument(): ?TypeDocument { return $this->typeDocument; }
    public function setTypeDocument(TypeDocument $typeDocument): self { $this->typeDocument = $typeDocument; return $this; }
    public function getBureauCourant(): ?Bureau { return $this->bureauCourant; }
    public function setBureauCourant(Bureau $bureauCourant): self
    {
        $this->bureauCourant = $bureauCourant;
        if ($this->bureauOrigine === null) {
            $this->bureauOrigine = $bureauCourant;
        }

        return $this;
    }
    public function getBureauOrigine(): ?Bureau { return $this->bureauOrigine; }
    public function setBureauOrigine(?Bureau $bureauOrigine): self { $this->bureauOrigine = $bureauOrigine; return $this; }
    public function getCreePar(): ?User { return $this->creePar; }
    public function setCreePar(User $creePar): self { $this->creePar = $creePar; return $this; }
    public function getStatutCourant(): DocumentStatus { return $this->statutCourant; }
    public function setStatutCourant(DocumentStatus $statut): self { $this->statutCourant = $statut; return $this; }
    public function getNiveauConfidentialite(): \App\Shared\Domain\Enum\ConfidentialityLevel { return $this->niveauConfidentialite; }
    public function setNiveauConfidentialite(\App\Shared\Domain\Enum\ConfidentialityLevel $niveau): self { $this->niveauConfidentialite = $niveau; return $this; }
    public function getObservation(): ?string { return $this->observation; }
    public function setObservation(?string $observation): self { $this->observation = $observation ? trim($observation) : null; return $this; }
    public function getWorkflowStatus(): string { return $this->statutCourant->value; }
    public function setWorkflowStatus(string $statut): void { $this->statutCourant = DocumentStatus::from($statut); }
    public function getStatutAvantBlocage(): ?DocumentStatus { return $this->statutAvantBlocage; }
    public function setStatutAvantBlocage(?DocumentStatus $statut): self { $this->statutAvantBlocage = $statut; return $this; }
    public function getNiveauValidation(): int { return $this->niveauValidation; }
    public function setNiveauValidation(int $niveau): self { $this->niveauValidation = max(0, min(3, $niveau)); return $this; }
    public function getClotureLe(): ?DateTimeImmutable { return $this->clotureLe; }
    public function cloturer(): void { $this->clotureLe = new DateTimeImmutable(); }
}
