<?php

declare(strict_types=1);

namespace App\Module\Security\Domain\Service;

use App\Module\Organisation\Domain\Entity\User;
use App\Shared\Domain\Exception\BusinessRuleViolation;

final class RolePolicy
{
    public const SECRETARY_ROLES = ['ROLE_SECRETARIAT', 'ROLE_SECRETAIRE_DIRECTION'];
    public const HIERARCHY_ROLES = ['ROLE_CHEF_BUREAU', 'ROLE_CHEF_DIVISION', 'ROLE_DIRECTRICE'];
    public const BUSINESS_ROLES = [
        'ROLE_SECRETARIAT', 'ROLE_SECRETAIRE_DIRECTION', 'ROLE_AGENT',
        'ROLE_CHEF_BUREAU', 'ROLE_CHEF_DIVISION', 'ROLE_DIRECTRICE',
        'ROLE_AUDITEUR', 'ROLE_SYSTEME',
    ];
    public const BLOCKER_ROLES = [
        'ROLE_SECRETARIAT', 'ROLE_SECRETAIRE_DIRECTION', 'ROLE_AGENT',
        'ROLE_CHEF_BUREAU', 'ROLE_CHEF_DIVISION', 'ROLE_DIRECTRICE', 'ROLE_SYSTEME',
    ];
    public const CLOSING_ROLES = [
        'ROLE_SECRETARIAT', 'ROLE_SECRETAIRE_DIRECTION', 'ROLE_CHEF_BUREAU', 'ROLE_DIRECTRICE',
    ];

    public function assertCanAccessBusiness(User $user): void
    {
        if (!$this->canAccessBusiness($user)) {
            throw new BusinessRuleViolation('Ce compte ne peut pas accéder aux dossiers métier.');
        }
    }

    public function assertCanCreateDocument(User $user): void
    {
        $this->assertAnyRole($user, self::SECRETARY_ROLES, 'Création réservée au secrétariat.');
    }

    public function assertCanAssign(User $user): void
    {
        $this->assertAnyRole($user, self::HIERARCHY_ROLES, 'Affectation réservée à la hiérarchie.');
    }

    public function assertCanTreat(User $user, ?User $official, ?User $actual): void
    {
        $this->assertInteractiveBusinessActor($user);

        if ($user->hasRoleCode('ROLE_DIRECTRICE')) {
            return;
        }

        $userId = $user->getId();
        $officialId = $official?->getId();
        $actualId = $actual?->getId();
        if ($userId === null || ($userId !== $officialId && $userId !== $actualId)) {
            throw new BusinessRuleViolation('Vous n’êtes pas l’exécutant désigné pour cette tâche.');
        }
    }

    public function assertCanRequestValidation(User $user, ?User $official, ?User $actual): void
    {
        $this->assertCanTreat($user, $official, $actual);
    }

    public function assertCanValidate(User $user, int $level): void
    {
        $this->assertInteractiveBusinessActor($user);

        $required = match ($level) {
            1 => 'ROLE_CHEF_BUREAU',
            2 => 'ROLE_CHEF_DIVISION',
            3 => 'ROLE_DIRECTRICE',
            default => throw new BusinessRuleViolation('Niveau de validation invalide.'),
        };

        if (!$user->hasRoleCode($required)) {
            throw new BusinessRuleViolation('Niveau de validation insuffisant pour cette décision.');
        }
    }

    public function canValidateLevel(User $user, int $level): bool
    {
        try {
            $this->assertCanValidate($user, $level);

            return true;
        } catch (BusinessRuleViolation) {
            return false;
        }
    }

    public function assertCanBlock(User $user): void
    {
        $this->assertAnyRole($user, self::BLOCKER_ROLES, 'Vous ne pouvez pas déclarer un blocage.');
    }

    public function assertCanResumeAssignment(User $user): void
    {
        $this->assertCanAssign($user);
    }

    public function assertCanResumeTreatment(User $user, ?User $official, ?User $actual): void
    {
        $this->assertCanTreat($user, $official, $actual);
    }

    public function assertCanResumeValidation(User $user, int $level): void
    {
        $this->assertCanValidate($user, $level);
    }

    public function assertCanClose(User $user): void
    {
        $this->assertAnyRole($user, self::CLOSING_ROLES, 'Vous ne pouvez pas clôturer ce dossier.');
    }

    public function assertCanArchive(User $user): void
    {
        $this->assertCanClose($user);
    }

    public function assertCanManageOrganisation(User $user): void
    {
        if (!$user->hasRoleCode('ROLE_ADMIN')) {
            throw new BusinessRuleViolation('Gestion organisationnelle réservée à l’administrateur technique.');
        }
    }

    public function canAccessBusiness(User $user): bool
    {
        foreach (self::BUSINESS_ROLES as $role) {
            if ($user->hasRoleCode($role)) {
                return true;
            }
        }

        return false;
    }

    private function assertInteractiveBusinessActor(User $user): void
    {
        if ($user->hasRoleCode('ROLE_ADMIN')) {
            throw new BusinessRuleViolation('L’administrateur technique ne peut prendre aucune décision métier.');
        }
        if ($user->hasRoleCode('ROLE_AUDITEUR')) {
            throw new BusinessRuleViolation('L’auditeur dispose uniquement d’un accès en lecture.');
        }
        $this->assertCanAccessBusiness($user);
    }

    /** @param list<string> $roles */
    private function assertAnyRole(User $user, array $roles, string $message): void
    {
        foreach ($roles as $role) {
            if ($user->hasRoleCode($role)) {
                return;
            }
        }

        throw new BusinessRuleViolation($message);
    }
}
