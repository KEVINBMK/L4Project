<?php

declare(strict_types=1);

namespace App\Module\Security\Infrastructure\Security;

use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Enum\TaskStatus;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class TaskVoter extends Voter
{
    public const CREATE = 'TACHE_CREATE';
    public const VIEW = 'TACHE_VIEW';
    public const START = 'TACHE_START';
    public const TRANSMIT = 'TACHE_TRANSMIT';
    public const REASSIGN = 'TACHE_REASSIGN';

    public function __construct(
        private readonly DocumentVisibilityService $visibility,
        private readonly RolePolicy $rolePolicy,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return \in_array($attribute, [
            self::CREATE,
            self::VIEW,
            self::START,
            self::TRANSMIT,
            self::REASSIGN,
        ], true) && ($subject instanceof Tache || ($attribute === self::CREATE && $subject === null));
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        if ($attribute === self::CREATE) {
            try {
                $this->rolePolicy->assertCanAssign($user);

                return true;
            } catch (\Throwable) {
                return false;
            }
        }

        if (!$subject instanceof Tache) {
            return false;
        }
        $document = $subject->getDocument();
        if ($document === null || !$this->visibility->canViewDocument($user, $document)) {
            return false;
        }

        return match ($attribute) {
            self::VIEW => true,
            self::REASSIGN => $this->visibility->canAssign($user, $document),
            self::START => $subject->getStatut() === TaskStatus::AFFECTEE
                && $this->isAssigneeOrDirector($user, $subject),
            self::TRANSMIT => $subject->getStatut() === TaskStatus::EN_COURS
                && $this->isAssigneeOrDirector($user, $subject),
            default => false,
        };
    }

    private function isAssigneeOrDirector(User $user, Tache $task): bool
    {
        if ($user->hasRoleCode('ROLE_DIRECTRICE')) {
            return true;
        }
        $officialId = $task->getResponsableOfficiel()?->getId();
        $actualId = $task->getExecutantReel()?->getId();
        $userId = $user->getId();

        return $userId !== null && ($userId === $officialId || $userId === $actualId);
    }
}
