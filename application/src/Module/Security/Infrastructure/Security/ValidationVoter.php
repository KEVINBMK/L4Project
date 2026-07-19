<?php

declare(strict_types=1);

namespace App\Module\Security\Infrastructure\Security;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Autorisations métier de validation hiérarchique (hors security.yaml seul).
 */
final class ValidationVoter extends Voter
{
    public const VALIDATE_LEVEL_1 = 'VALIDATE_LEVEL_1';
    public const VALIDATE_LEVEL_2 = 'VALIDATE_LEVEL_2';
    public const VALIDATE_LEVEL_3 = 'VALIDATE_LEVEL_3';
    public const VALIDATE_FINAL = 'VALIDATE_FINAL';

    public function __construct(private readonly RolePolicy $policy)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [
            self::VALIDATE_LEVEL_1,
            self::VALIDATE_LEVEL_2,
            self::VALIDATE_LEVEL_3,
            self::VALIDATE_FINAL,
        ], true);
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        $level = match ($attribute) {
            self::VALIDATE_LEVEL_1 => 1,
            self::VALIDATE_LEVEL_2 => 2,
            self::VALIDATE_LEVEL_3, self::VALIDATE_FINAL => 3,
            default => 0,
        };

        return $this->policy->canValidateLevel($user, $level);
    }
}
