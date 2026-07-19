<?php

declare(strict_types=1);

namespace App\Module\Security\Infrastructure\Security;

use App\Module\Organisation\Domain\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Gestion technique de l’organisation (utilisateurs, bureaux, rôles).
 */
final class OrganisationVoter extends Voter
{
    public const MANAGE = 'ORGANISATION_MANAGE';
    public const VIEW_ROLES = 'ORGANISATION_VIEW_ROLES';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [self::MANAGE, self::VIEW_ROLES], true);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        return $user instanceof User && $user->hasRoleCode('ROLE_ADMIN');
    }
}
