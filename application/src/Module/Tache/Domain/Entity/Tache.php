<?php

declare(strict_types=1);

namespace App\Module\Tache\Domain\Entity;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\DeviationReason;
use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use App\Shared\Infrastructure\Doctrine\Traits\TimestampableTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TacheRepository::class)]
#[ORM\Table(name: 'taches')]
#[ORM\UniqueConstraint(name: 'UNIQ_TASK_PUBLIC_ID', columns: ['public_id'])]
#[ORM\UniqueConstraint(name: 'UNIQ_TASK_DOCUMENT', columns: ['document_id'])]
#[ORM\Index(name: 'IDX_TASK_OFFICIAL', columns: ['responsable_officiel_id'])]
#[ORM\Index(name: 'IDX_TASK_ACTUAL', columns: ['executant_reel_id'])]
#[ORM\HasLifecycleCallbacks]
class Tache
{
    use EntityIdentityTrait;
    use TimestampableTrait;

    #[ORM\OneToOne(targetEntity: Document::class)]
    #[ORM\JoinColumn(nullable: false, unique: true, onDelete: 'CASCADE')]
    private ?Document $document = null;

    #[ORM\Column(length: 180)]
    private string $titre = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\ManyToOne(targetEntity: Bureau::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Bureau $bureauResponsable = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $createur = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $responsableOfficiel = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $executantReel = null;

    #[ORM\Column(length: 30, enumType: DeviationReason::class, nullable: true)]
    private ?DeviationReason $motifEcart = null;

    #[ORM\Column(length: 20, enumType: Priority::class)]
    private Priority $priorite = Priority::NORMALE;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $echeance = null;

    #[ORM\Column(length: 40, enumType: TaskStatus::class)]
    private TaskStatus $statut = TaskStatus::CREEE;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $demarreeLe = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $transmiseLe = null;

    public function __construct()
    {
        $this->initializePublicId();
        $this->initializeTimestamps();
    }

    #[ORM\PrePersist]
    public function prePersist(): void { $this->initializePublicId(); $this->initializeTimestamps(); }
    #[ORM\PreUpdate]
    public function preUpdate(): void { $this->touch(); }

    public function getDocument(): ?Document { return $this->document; }
    public function setDocument(Document $document): self
    {
        $this->document = $document;
        if ($this->titre === '') {
            $this->titre = 'Traitement : '.$document->getReference();
        }
        if ($this->bureauResponsable === null) {
            $this->bureauResponsable = $document->getBureauCourant();
        }

        return $this;
    }
    public function getTitre(): string { return $this->titre; }
    public function setTitre(string $titre): self { $this->titre = trim($titre); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): self { $this->description = $description ? trim($description) : null; return $this; }
    public function getBureauResponsable(): ?Bureau { return $this->bureauResponsable; }
    public function setBureauResponsable(?Bureau $bureauResponsable): self { $this->bureauResponsable = $bureauResponsable; return $this; }
    public function getCreateur(): ?User { return $this->createur; }
    public function setCreateur(?User $createur): self { $this->createur = $createur; return $this; }
    public function getResponsableOfficiel(): ?User { return $this->responsableOfficiel; }
    public function setResponsableOfficiel(User $user): self { $this->responsableOfficiel = $user; return $this; }
    public function getExecutantReel(): ?User { return $this->executantReel; }
    public function setExecutantReel(?User $user): self { $this->executantReel = $user; return $this; }
    public function getMotifEcart(): ?DeviationReason { return $this->motifEcart; }
    public function setMotifEcart(?DeviationReason $motif): self { $this->motifEcart = $motif; return $this; }
    public function getPriorite(): Priority { return $this->priorite; }
    public function setPriorite(Priority $priorite): self { $this->priorite = $priorite; return $this; }
    public function getEcheance(): ?DateTimeImmutable { return $this->echeance; }
    public function setEcheance(?DateTimeImmutable $echeance): self { $this->echeance = $echeance; return $this; }
    public function getStatut(): TaskStatus { return $this->statut; }
    public function setStatut(TaskStatus $statut): self { $this->statut = $statut; return $this; }
    public function getDemarreeLe(): ?DateTimeImmutable { return $this->demarreeLe; }
    public function demarrer(): void { $this->demarreeLe ??= new DateTimeImmutable(); $this->statut = TaskStatus::EN_COURS; }
    public function getTransmiseLe(): ?DateTimeImmutable { return $this->transmiseLe; }
    public function transmettre(): void { $this->transmiseLe = new DateTimeImmutable(); $this->statut = TaskStatus::TRANSMISE; }
    public function demanderValidation(): void
    {
        $this->markSubmittedForValidation();
        $this->statut = TaskStatus::EN_VALIDATION_BUREAU;
    }
    public function markSubmittedForValidation(): void
    {
        $this->transmiseLe ??= new DateTimeImmutable();
    }
}
