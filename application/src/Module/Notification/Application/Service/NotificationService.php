<?php

declare(strict_types=1);

namespace App\Module\Notification\Application\Service;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use Doctrine\ORM\EntityManagerInterface;

final class NotificationService
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    /**
     * Crée une notification interne non lue.
     * Le paramètre $type accepte encore les codes Phase 3 « INFO » / « ALERTE ».
     */
    public function notify(
        User $user,
        string $title,
        string $message,
        string|NotificationType $type = NotificationType::INFO,
        ?Document $document = null,
        ?Tache $tache = null,
        ?string $lien = null,
    ): Notification {
        $notification = Notification::create(
            $user,
            NotificationType::fromCode($type),
            $title,
            $message,
            $document,
            $tache,
            $lien,
        );
        $this->entityManager->persist($notification);

        return $notification;
    }
}
