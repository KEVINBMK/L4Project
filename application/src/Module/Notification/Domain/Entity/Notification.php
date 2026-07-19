<?php

declare(strict_types=1);

namespace App\Module\Notification\Domain\Entity;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
#[ORM\Table(name: 'notifications')]
#[ORM\UniqueConstraint(name: 'UNIQ_NOTIFICATION_PUBLIC_ID', columns: ['public_id'])]
#[ORM\Index(name: 'IDX_NOTIFICATION_USER', columns: ['destinataire_id'])]
#[ORM\Index(name: 'IDX_NOTIFICATION_USER_LUE', columns: ['destinataire_id', 'lue_le'])]
#[ORM\Index(name: 'IDX_NOTIFICATION_DOCUMENT', columns: ['document_id'])]
#[ORM\Index(name: 'IDX_NOTIFICATION_TACHE', columns: ['tache_id'])]
class Notification
{
    use EntityIdentityTrait;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $destinataire = null;

    #[ORM\Column(length: 40, enumType: NotificationType::class)]
    private NotificationType $type = NotificationType::INFO;

    #[ORM\Column(length: 160)]
    private string $titre = '';

    #[ORM\Column(type: 'text')]
    private string $message = '';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $lien = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $lueLe = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private DateTimeImmutable $createdAt;

    #[ORM\ManyToOne(targetEntity: Document::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Document $document = null;

    #[ORM\ManyToOne(targetEntity: Tache::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Tache $tache = null;

    public function __construct()
    {
        $this->initializePublicId();
        $this->createdAt = new DateTimeImmutable();
    }

    public static function create(
        User $destinataire,
        NotificationType $type,
        string $titre,
        string $message,
        ?Document $document = null,
        ?Tache $tache = null,
        ?string $lien = null,
    ): self {
        $notification = new self();
        $notification->assignDestinataire($destinataire);
        $notification->type = $type;
        $notification->setTitre($titre);
        $notification->setMessage($message);

        if ($document !== null) {
            $notification->associerDocument($document);
        }
        if ($tache !== null) {
            $notification->associerTache($tache);
        }
        if ($lien !== null && $lien !== '') {
            $notification->setLien($lien);
        }

        return $notification;
    }

    public function getDestinataire(): ?User
    {
        return $this->destinataire;
    }

    /**
     * Compatibilité Phase 3 / Doctrine. Le destinataire ne peut pas être changé après attribution.
     */
    public function setDestinataire(User $user): self
    {
        $this->assignDestinataire($user);

        return $this;
    }

    public function getType(): NotificationType
    {
        return $this->type;
    }

    public function setType(string|NotificationType $type): self
    {
        $this->type = NotificationType::fromCode($type);

        return $this;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): self
    {
        $normalized = $this->sanitizePlainText($titre);
        if ($normalized === '') {
            throw new BusinessRuleViolation('Le titre de la notification est obligatoire.');
        }
        if (mb_strlen($normalized) > 160) {
            throw new BusinessRuleViolation('Le titre de la notification ne peut pas dépasser 160 caractères.');
        }
        $this->titre = $normalized;

        return $this;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): self
    {
        $normalized = $this->sanitizePlainText($message);
        if ($normalized === '') {
            throw new BusinessRuleViolation('Le message de la notification est obligatoire.');
        }
        $this->message = $normalized;

        return $this;
    }

    public function getLien(): ?string
    {
        return $this->lien;
    }

    public function setLien(?string $lien): self
    {
        if ($lien === null || trim($lien) === '') {
            $this->lien = null;

            return $this;
        }

        $this->lien = $this->assertInternalLink($lien);

        return $this;
    }

    public function getLueLe(): ?DateTimeImmutable
    {
        return $this->lueLe;
    }

    public function getDateLecture(): ?DateTimeImmutable
    {
        return $this->lueLe;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getDateCreation(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getDocument(): ?Document
    {
        return $this->document;
    }

    public function getTache(): ?Tache
    {
        return $this->tache;
    }

    public function estLue(): bool
    {
        return $this->lueLe !== null;
    }

    public function marquerCommeLue(): void
    {
        if ($this->lueLe !== null) {
            return;
        }

        $this->lueLe = new DateTimeImmutable();
    }

    public function associerDocument(Document $document): self
    {
        $this->document = $document;

        return $this;
    }

    public function associerTache(Tache $tache): self
    {
        $this->tache = $tache;

        return $this;
    }

    public function obtenirLienInterne(): ?string
    {
        if ($this->lien !== null && $this->lien !== '') {
            return $this->lien;
        }

        if ($this->document !== null) {
            return '/documents/'.$this->document->getPublicId();
        }

        if ($this->tache !== null) {
            return '/taches/'.$this->tache->getPublicId();
        }

        return null;
    }

    private function assignDestinataire(User $user): void
    {
        if ($this->destinataire !== null && $this->destinataire !== $user) {
            throw new BusinessRuleViolation('Le destinataire d’une notification ne peut pas être modifié.');
        }

        $this->destinataire = $user;
    }

    private function sanitizePlainText(string $value): string
    {
        $withoutTags = strip_tags($value);

        return trim(html_entity_decode($withoutTags, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    private function assertInternalLink(string $lien): string
    {
        $normalized = trim($lien);
        $lower = strtolower($normalized);

        if (
            str_starts_with($lower, 'http://')
            || str_starts_with($lower, 'https://')
            || str_starts_with($lower, '//')
            || str_starts_with($lower, 'javascript:')
            || str_starts_with($lower, 'data:')
            || str_contains($normalized, "\n")
            || str_contains($normalized, "\r")
        ) {
            throw new BusinessRuleViolation('Le lien d’une notification doit rester un chemin interne relatif.');
        }

        if (!str_starts_with($normalized, '/')) {
            throw new BusinessRuleViolation('Le lien d’une notification doit commencer par « / ».');
        }

        if (mb_strlen($normalized) > 255) {
            throw new BusinessRuleViolation('Le lien interne ne peut pas dépasser 255 caractères.');
        }

        return $normalized;
    }
}
