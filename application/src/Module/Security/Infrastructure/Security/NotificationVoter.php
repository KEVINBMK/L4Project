<?php

declare(strict_types=1);

namespace App\Module\Security\Infrastructure\Security;

use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Organisation\Domain\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Une notification n’est visible / marquable que par son destinataire.
 * ROLE_ADMIN ne voit jamais automatiquement les notifications métier des autres.
 */
final class NotificationVoter extends Voter
{
    public const VIEW = 'NOTIFICATION_VIEW';
    public const MARK_READ = 'NOTIFICATION_MARK_READ';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::VIEW, self::MARK_READ], true)
            && $subject instanceof Notification;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User || !$subject instanceof Notification) {
            return false;
        }

        $destinataire = $subject->getDestinataire();
        if ($destinataire === null) {
            return false;
        }

        $userId = $user->getId();
        $destinataireId = $destinataire->getId();

        return $userId !== null
            && $destinataireId !== null
            && $userId === $destinataireId;
    }
}
