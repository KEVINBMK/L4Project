<?php

declare(strict_types=1);

namespace App\Module\Security\Domain\Service;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tracabilite\Domain\Entity\HistoriqueAction;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Règles centralisées de visibilité des dossiers (hors Twig / contrôleurs).
 */
final class DocumentVisibilityService
{
    public function __construct(
        private readonly RolePolicy $rolePolicy,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function canViewDocument(User $user, Document $document): bool
    {
        if ($user->hasRoleCode('ROLE_ADMIN')) {
            return false;
        }
        if (!$this->rolePolicy->canAccessBusiness($user)) {
            return false;
        }
        if ($this->hasGlobalDocumentScope($user)) {
            return true;
        }
        if ($user->hasRoleCode('ROLE_CHEF_BUREAU')) {
            return $this->sameBureau($user, $document);
        }
        if ($user->hasRoleCode('ROLE_AGENT')) {
            return $this->isAgentLinked($user, $document);
        }

        return false;
    }

    public function canViewConfidential(User $user, Document $document): bool
    {
        if (!$this->canViewDocument($user, $document)) {
            return false;
        }
        if ($user->hasRoleCode('ROLE_SECRETARIAT') || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION') || $user->hasRoleCode('ROLE_AUDITEUR')) {
            return false;
        }

        return true;
    }

    public function canAssign(User $user, Document $document): bool
    {
        try {
            $this->rolePolicy->assertCanAssign($user);
        } catch (\Throwable) {
            return false;
        }

        if ($user->hasRoleCode('ROLE_DIRECTRICE') || $user->hasRoleCode('ROLE_CHEF_DIVISION')) {
            return true;
        }

        return $user->hasRoleCode('ROLE_CHEF_BUREAU') && $this->sameBureau($user, $document);
    }

    public function canValidate(User $user, Document $document): bool
    {
        $level = max(1, min(3, $document->getNiveauValidation() + 1));

        return $this->rolePolicy->canValidateLevel($user, $level);
    }

    public function canEditMetadata(User $user, Document $document): bool
    {
        if ($user->hasRoleCode('ROLE_ADMIN') || !$this->canViewDocument($user, $document)) {
            return false;
        }

        return $user->hasRoleCode('ROLE_SECRETARIAT') || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION');
    }

    public function hasGlobalDocumentScope(User $user): bool
    {
        return $user->hasRoleCode('ROLE_DIRECTRICE')
            || $user->hasRoleCode('ROLE_CHEF_DIVISION')
            || $user->hasRoleCode('ROLE_SECRETARIAT')
            || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION')
            || $user->hasRoleCode('ROLE_AUDITEUR');
    }

    public function isTechnicalAdminOnly(User $user): bool
    {
        return $user->hasRoleCode('ROLE_ADMIN') && count($user->getRoles()) === 2;
    }

    public function primaryDashboardRole(User $user): string
    {
        if ($user->hasRoleCode('ROLE_ADMIN') && !$this->rolePolicy->canAccessBusiness($user)) {
            return 'administrateur';
        }
        if ($user->hasRoleCode('ROLE_DIRECTRICE')) {
            return 'directrice';
        }
        if ($user->hasRoleCode('ROLE_CHEF_DIVISION')) {
            return 'chef_division';
        }
        if ($user->hasRoleCode('ROLE_CHEF_BUREAU')) {
            return 'chef_bureau';
        }
        if ($user->hasRoleCode('ROLE_SECRETARIAT') || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION')) {
            return 'secretariat';
        }

        return 'agent';
    }

    public function isAgentLinked(User $user, Document $document): bool
    {
        if ($document->getCreePar()?->getId() === $user->getId()) {
            return true;
        }

        $taskLinked = (int) $this->entityManager->createQueryBuilder()
            ->select('COUNT(t.id)')
            ->from(Tache::class, 't')
            ->andWhere('t.document = :document')
            ->andWhere('t.responsableOfficiel = :user OR t.executantReel = :user')
            ->setParameter('document', $document)
            ->setParameter('user', $user)
            ->getQuery()->getSingleScalarResult() > 0;
        if ($taskLinked) {
            return true;
        }

        return (int) $this->entityManager->createQueryBuilder()
            ->select('COUNT(h.id)')
            ->from(HistoriqueAction::class, 'h')
            ->andWhere('h.document = :document')
            ->andWhere('h.acteur = :user')
            ->setParameter('document', $document)
            ->setParameter('user', $user)
            ->getQuery()->getSingleScalarResult() > 0;
    }

    private function sameBureau(User $user, Document $document): bool
    {
        $userBureau = $user->getBureau();
        $docBureau = $document->getBureauCourant();

        return $userBureau !== null
            && $docBureau !== null
            && $userBureau->getId() !== null
            && $userBureau->getId() === $docBureau->getId();
    }
}
