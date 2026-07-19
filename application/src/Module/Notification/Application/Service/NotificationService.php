<?php

declare(strict_types=1);

namespace App\Module\Notification\Application\Service;

use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Organisation\Domain\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class NotificationService
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    public function notify(User $user, string $title, string $message, string $type = 'INFO'): Notification
    {
        $notification = (new Notification())
            ->setDestinataire($user)
            ->setTitre($title)
            ->setMessage($message)
            ->setType($type);
        $this->entityManager->persist($notification);
        return $notification;
    }
}
