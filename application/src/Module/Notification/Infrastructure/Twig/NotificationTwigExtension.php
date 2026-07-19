<?php

declare(strict_types=1);

namespace App\Module\Notification\Infrastructure\Twig;

use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Domain\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Compteur non-lus centralisé pour le header (une requête max par requête HTTP).
 */
final class NotificationTwigExtension extends AbstractExtension
{
    private ?int $cachedUnreadCount = null;

    public function __construct(
        private readonly Security $security,
        private readonly NotificationRepository $notifications,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('systra_unread_notification_count', $this->unreadCount(...)),
        ];
    }

    public function unreadCount(): int
    {
        if ($this->cachedUnreadCount !== null) {
            return $this->cachedUnreadCount;
        }

        $user = $this->security->getUser();
        if (!$user instanceof User || $user->getId() === null) {
            return $this->cachedUnreadCount = 0;
        }

        return $this->cachedUnreadCount = $this->notifications->countUnreadForUser($user);
    }
}
