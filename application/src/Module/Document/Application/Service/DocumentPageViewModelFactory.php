<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use App\Module\Document\Application\ViewModel\DocumentPageViewModel;
use App\Module\Document\Application\ViewModel\UiAction;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Enum\DocumentStatus;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

/**
 * Prépare les actions de la fiche document côté serveur.
 * Twig n’applique plus la matrice rôle × statut.
 */
final class DocumentPageViewModelFactory
{
    public function __construct(
        private readonly UrlGeneratorInterface $urls,
        private readonly AuthorizationCheckerInterface $auth,
        private readonly RolePolicy $rolePolicy,
    ) {
    }

    public function create(Document $document, ?Tache $task, User $user, bool $canViewConfidential): DocumentPageViewModel
    {
        $status = $document->getStatutCourant();
        $statusValue = $status->value;
        $isHierarchy = $user->hasRoleCode('ROLE_CHEF_BUREAU')
            || $user->hasRoleCode('ROLE_CHEF_DIVISION')
            || $user->hasRoleCode('ROLE_DIRECTRICE');
        $isSecretary = $user->hasRoleCode('ROLE_SECRETARIAT')
            || $user->hasRoleCode('ROLE_SECRETAIRE_DIRECTION');
        $isAuditor = $user->hasRoleCode('ROLE_AUDITEUR');
        $isAdmin = $user->hasRoleCode('ROLE_ADMIN') && !$this->rolePolicy->canAccessBusiness($user);
        $isAssignee = $task !== null && (
            $user->hasRoleCode('ROLE_DIRECTRICE')
            || ($task->getResponsableOfficiel() !== null && $task->getResponsableOfficiel()->getPublicId() === $user->getPublicId())
            || ($task->getExecutantReel() !== null && $task->getExecutantReel()->getPublicId() === $user->getPublicId())
        );

        $awaitingValidation = in_array($statusValue, [
            DocumentStatus::EN_ATTENTE_VALIDATION->value,
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value,
        ], true);

        $canValidate = $this->canValidate($document, $user, $statusValue);
        $canBlock = !$isAuditor && !$isAdmin;
        $canClose = $isSecretary || $user->hasRoleCode('ROLE_CHEF_BUREAU') || $user->hasRoleCode('ROLE_DIRECTRICE');

        $primary = null;
        $secondary = [];
        $destructive = [];
        $notice = '';

        if ($isAuditor || $isAdmin) {
            $notice = 'Mode consultation : aucune décision métier n’est proposée ici.';
        } else {
            if ($statusValue === DocumentStatus::ENREGISTRE->value && $isHierarchy) {
                $primary = $this->transition('Mettre en action', $document, 'mettre-en-action', 'primary');
            }
            if (in_array($statusValue, [DocumentStatus::MIS_EN_ACTION->value, DocumentStatus::AFFECTE->value], true) && $isHierarchy) {
                $primary = new UiAction(
                    'Affecter',
                    $this->urls->generate('app_tasks_assign', ['documentPublicId' => $document->getPublicId()]),
                    'primary',
                );
            }
            if ($task !== null && in_array($statusValue, [DocumentStatus::AFFECTE->value, DocumentStatus::RETOURNE_CORRECTION->value], true) && $isAssignee) {
                $action = $statusValue === DocumentStatus::RETOURNE_CORRECTION->value ? 'corriger' : 'demarrer';
                $label = $statusValue === DocumentStatus::RETOURNE_CORRECTION->value ? 'Corriger' : 'Commencer';
                $primary = $this->transition($label, $document, $action, 'primary');
            }
            if ($task !== null && $statusValue === DocumentStatus::EN_TRAITEMENT->value && $isAssignee) {
                $primary = $this->transition('Transmettre', $document, 'transmettre', 'primary');
            }
            if ($task !== null && $statusValue === DocumentStatus::TRANSMIS->value && $isAssignee) {
                $primary = $this->transition('Soumettre à validation', $document, 'demander-validation', 'primary');
            }
            if ($awaitingValidation && $canValidate) {
                $primary = $this->transition('Valider', $document, 'valider', 'success');
                $destructive[] = $this->transition('Retourner pour correction', $document, 'retourner', 'outline-warning');
                $destructive[] = $this->transition('Rejeter', $document, 'rejeter', 'outline-danger', true);
            }
            if (in_array($statusValue, [
                DocumentStatus::MIS_EN_ACTION->value,
                DocumentStatus::AFFECTE->value,
                DocumentStatus::EN_TRAITEMENT->value,
                DocumentStatus::TRANSMIS->value,
                DocumentStatus::EN_ATTENTE_VALIDATION->value,
                DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value,
                DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value,
                DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value,
                DocumentStatus::RETOURNE_CORRECTION->value,
            ], true) && $canBlock) {
                $destructive[] = $this->transition('Bloquer', $document, 'bloquer', 'outline-danger', true);
            }
            if ($statusValue === DocumentStatus::BLOQUE->value) {
                $previous = $document->getStatutAvantBlocage()?->value;
                $canResume =
                    (in_array($previous, [DocumentStatus::MIS_EN_ACTION->value, DocumentStatus::AFFECTE->value], true) && $isHierarchy)
                    || (in_array($previous, [DocumentStatus::EN_TRAITEMENT->value, DocumentStatus::RETOURNE_CORRECTION->value], true) && $isAssignee)
                    || (in_array($previous, [
                        DocumentStatus::TRANSMIS->value,
                        DocumentStatus::EN_ATTENTE_VALIDATION->value,
                        DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value,
                        DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value,
                        DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value,
                    ], true) && $canValidate);
                if ($canResume) {
                    $primary = $this->transition('Reprendre le circuit', $document, 'reprendre', 'primary');
                }
            }
            if ($statusValue === DocumentStatus::VALIDE->value && $canClose) {
                $primary = $this->transition('Clôturer', $document, 'cloturer', 'primary');
            }
            if ($statusValue === DocumentStatus::CLOTURE->value && $canClose) {
                $primary = $this->transition('Archiver', $document, 'archiver', 'primary');
            }
        }

        if ($this->auth->isGranted(DocumentVoter::EDIT, $document)) {
            $secondary[] = new UiAction(
                'Modifier',
                $this->urls->generate('app_documents_edit', ['publicId' => $document->getPublicId()]),
            );
        }
        if ($task !== null) {
            $secondary[] = new UiAction(
                'Voir la tâche',
                $this->urls->generate('app_tasks_show', ['publicId' => $task->getPublicId()]),
            );
            if ($isHierarchy && in_array($statusValue, [
                DocumentStatus::AFFECTE->value,
                DocumentStatus::EN_TRAITEMENT->value,
                DocumentStatus::RETOURNE_CORRECTION->value,
            ], true)) {
                $secondary[] = new UiAction(
                    'Réaffecter',
                    $this->urls->generate('app_tasks_assign', ['documentPublicId' => $document->getPublicId()]),
                );
            }
        }

        $steps = ['Reçu', 'Affecté', 'En traitement', 'En validation', 'Décidé', 'Clôturé'];
        $progressIndex = $this->progressIndex($statusValue);
        $concerned = null;
        if ($task !== null) {
            $person = $task->getExecutantReel() ?? $task->getResponsableOfficiel();
            $concerned = $person?->getNomComplet();
        }

        return new DocumentPageViewModel(
            primaryAction: $primary,
            secondaryActions: $secondary,
            destructiveActions: $destructive,
            currentStep: $status->label(),
            nextStep: $primary?->label ?? 'Aucune action requise de votre part',
            progressLabel: sprintf('Étape %d sur %d', $progressIndex + 1, count($steps)),
            progressSteps: $steps,
            progressIndex: $progressIndex,
            canViewConfidential: $canViewConfidential,
            concernedPerson: $concerned,
            consultationNotice: $notice,
        );
    }

    private function canValidate(Document $document, User $user, string $statusValue): bool
    {
        $nextLevel = $document->getNiveauValidation() + 1;

        return ($nextLevel === 1 && $user->hasRoleCode('ROLE_CHEF_BUREAU') && in_array($statusValue, [DocumentStatus::EN_ATTENTE_VALIDATION->value, DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value], true))
            || ($nextLevel === 2 && $user->hasRoleCode('ROLE_CHEF_DIVISION') && in_array($statusValue, [DocumentStatus::EN_ATTENTE_VALIDATION->value, DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value], true))
            || ($nextLevel === 3 && $user->hasRoleCode('ROLE_DIRECTRICE') && in_array($statusValue, [DocumentStatus::EN_ATTENTE_VALIDATION->value, DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value], true))
            || ($statusValue === DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value && $user->hasRoleCode('ROLE_CHEF_BUREAU'))
            || ($statusValue === DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value && $user->hasRoleCode('ROLE_CHEF_DIVISION'))
            || ($statusValue === DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value && $user->hasRoleCode('ROLE_DIRECTRICE'));
    }

    private function transition(string $label, Document $document, string $action, string $variant, bool $destructive = false): UiAction
    {
        return new UiAction(
            $label,
            $this->urls->generate('app_documents_transition', [
                'publicId' => $document->getPublicId(),
                'action' => $action,
            ]),
            $variant,
            $destructive,
        );
    }

    private function progressIndex(string $statusValue): int
    {
        return match ($statusValue) {
            DocumentStatus::RECU->value, DocumentStatus::ENREGISTRE->value => 0,
            DocumentStatus::MIS_EN_ACTION->value, DocumentStatus::AFFECTE->value => 1,
            DocumentStatus::EN_TRAITEMENT->value, DocumentStatus::TRANSMIS->value, DocumentStatus::RETOURNE_CORRECTION->value => 2,
            DocumentStatus::EN_ATTENTE_VALIDATION->value,
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU->value,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION->value,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION->value,
            DocumentStatus::BLOQUE->value => 3,
            DocumentStatus::VALIDE->value, DocumentStatus::REJETE->value => 4,
            DocumentStatus::CLOTURE->value, DocumentStatus::ARCHIVE->value => 5,
            default => 0,
        };
    }
}
