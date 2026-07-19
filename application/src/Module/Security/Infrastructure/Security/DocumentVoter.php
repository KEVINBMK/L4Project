<?php

declare(strict_types=1);

namespace App\Module\Security\Infrastructure\Security;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class DocumentVoter extends Voter
{
    public const CREATE = 'DOCUMENT_CREATE';
    public const VIEW = 'DOCUMENT_VIEW';
    public const EDIT = 'DOCUMENT_EDIT';
    public const ASSIGN = 'DOCUMENT_ASSIGN';
    public const VALIDATE = 'DOCUMENT_VALIDATE';
    public const VIEW_CONFIDENTIAL = 'DOCUMENT_VIEW_CONFIDENTIAL';
    public const TRANSITION = 'DOCUMENT_TRANSITION';

    public function __construct(
        private readonly DocumentVisibilityService $visibility,
        private readonly RolePolicy $rolePolicy,
    ) {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        if ($attribute === self::CREATE) {
            return $subject === null || $subject instanceof Document;
        }

        return \in_array($attribute, [
            self::VIEW,
            self::EDIT,
            self::ASSIGN,
            self::VALIDATE,
            self::VIEW_CONFIDENTIAL,
            self::TRANSITION,
        ], true) && $subject instanceof Document;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        if ($attribute === self::CREATE) {
            try {
                $this->rolePolicy->assertCanCreateDocument($user);

                return true;
            } catch (\Throwable) {
                return false;
            }
        }

        if (!$subject instanceof Document) {
            return false;
        }

        return match ($attribute) {
            self::VIEW => $this->visibility->canViewDocument($user, $subject),
            self::EDIT => $this->visibility->canEditMetadata($user, $subject),
            self::ASSIGN => $this->visibility->canAssign($user, $subject),
            self::VALIDATE => $this->visibility->canValidate($user, $subject),
            self::VIEW_CONFIDENTIAL => $this->visibility->canViewConfidential($user, $subject),
            self::TRANSITION => $this->visibility->canViewDocument($user, $subject)
                && !$user->hasRoleCode('ROLE_AUDITEUR')
                && !$user->hasRoleCode('ROLE_ADMIN'),
            default => false,
        };
    }
}
