<?php

declare(strict_types=1);

namespace App\Module\Tracabilite\Domain\Entity;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistoriqueActionRepository::class)]
#[ORM\Table(name: 'historique_actions')]
#[ORM\UniqueConstraint(name: 'UNIQ_HISTORY_PUBLIC_ID', columns: ['public_id'])]
#[ORM\Index(name: 'IDX_HISTORY_DOCUMENT', columns: ['document_id'])]
#[ORM\Index(name: 'IDX_HISTORY_TASK', columns: ['tache_id'])]
#[ORM\Index(name: 'IDX_HISTORY_ACTOR', columns: ['acteur_id'])]
#[ORM\Index(name: 'idx_historique_document_date', columns: ['document_id', 'created_at'])]
class HistoriqueAction
{
    use EntityIdentityTrait;

    #[ORM\ManyToOne(targetEntity: Document::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Document $document = null;

    #[ORM\ManyToOne(targetEntity: Tache::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Tache $tache = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private ?User $acteur = null;

    #[ORM\Column(length: 40, enumType: EventType::class)]
    private EventType $typeEvenement = EventType::RECEPTION;

    #[ORM\Column(length: 80)]
    private string $action = '';

    #[ORM\Column(length: 40, nullable: true)]
    private ?string $ancienStatut = null;

    #[ORM\Column(length: 40)]
    private string $nouveauStatut = '';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $motif = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $observation = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $adresseIp = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $userAgent = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->initializePublicId();
        $this->createdAt = new DateTimeImmutable();
    }

    public function getDocument(): ?Document { return $this->document; }
    public function setDocument(Document $document): self { $this->document = $document; return $this; }
    public function getTache(): ?Tache { return $this->tache; }
    public function setTache(?Tache $tache): self { $this->tache = $tache; return $this; }
    public function getActeur(): ?User { return $this->acteur; }
    public function setActeur(User $acteur): self { $this->acteur = $acteur; return $this; }
    public function getTypeEvenement(): EventType { return $this->typeEvenement; }
    public function setTypeEvenement(EventType $type): self { $this->typeEvenement = $type; return $this; }
    public function getAction(): string { return $this->action; }
    public function setAction(string $action): self { $this->action = $action; return $this; }
    public function getAncienStatut(): ?string { return $this->ancienStatut; }
    public function setAncienStatut(?string $statut): self { $this->ancienStatut = $statut; return $this; }
    public function getNouveauStatut(): string { return $this->nouveauStatut; }
    public function setNouveauStatut(string $statut): self { $this->nouveauStatut = $statut; return $this; }
    public function getMotif(): ?string { return $this->motif; }
    public function setMotif(?string $motif): self { $this->motif = $motif ? trim($motif) : null; return $this; }
    public function getObservation(): ?string { return $this->observation; }
    public function setObservation(?string $observation): self { $this->observation = $observation ? trim($observation) : null; return $this; }
    public function setAdresseIp(?string $ip): self { $this->adresseIp = $ip; return $this; }
    public function getAdresseIp(): ?string { return $this->adresseIp; }
    public function setUserAgent(?string $userAgent): self { $this->userAgent = $userAgent ? mb_substr($userAgent, 0, 255) : null; return $this; }
    public function getUserAgent(): ?string { return $this->userAgent; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}
