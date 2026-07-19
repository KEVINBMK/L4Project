<?php

declare(strict_types=1);

namespace App\Module\Notification\Domain\Entity;

use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use App\Shared\Infrastructure\Doctrine\Traits\EntityIdentityTrait;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: NotificationRepository::class)]
#[ORM\Table(name: 'notifications')]
#[ORM\UniqueConstraint(name: 'UNIQ_NOTIFICATION_PUBLIC_ID', columns: ['public_id'])]
#[ORM\Index(name: 'IDX_NOTIFICATION_USER', columns: ['destinataire_id'])]
class Notification
{
    use EntityIdentityTrait;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $destinataire = null;

    #[ORM\Column(length: 160)]
    private string $titre = '';

    #[ORM\Column(type: 'text')]
    private string $message = '';

    #[ORM\Column(length: 30)]
    private string $type = 'INFO';

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?DateTimeImmutable $lueLe = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->initializePublicId();
        $this->createdAt = new DateTimeImmutable();
    }

    public function getDestinataire(): ?User { return $this->destinataire; }
    public function setDestinataire(User $user): self { $this->destinataire = $user; return $this; }
    public function getTitre(): string { return $this->titre; }
    public function setTitre(string $titre): self { $this->titre = trim($titre); return $this; }
    public function getMessage(): string { return $this->message; }
    public function setMessage(string $message): self { $this->message = trim($message); return $this; }
    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = strtoupper($type); return $this; }
    public function getLueLe(): ?DateTimeImmutable { return $this->lueLe; }
    public function marquerCommeLue(): void { $this->lueLe = new DateTimeImmutable(); }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}
