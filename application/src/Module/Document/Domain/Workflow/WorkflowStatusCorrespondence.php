<?php

declare(strict_types=1);

namespace App\Module\Document\Domain\Workflow;

use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;

/**
 * Correspondance centralisée Document ↔ Tâche et résolution des transitions hiérarchiques.
 * Un seul moteur : Symfony Workflow document_lifecycle + DocumentTransitionService.
 */
final class WorkflowStatusCorrespondence
{
    /**
     * Statut de tâche attendu pour un statut document donné (cohérence métier).
     */
    public function expectedTaskStatus(DocumentStatus $documentStatus): ?TaskStatus
    {
        return match ($documentStatus) {
            DocumentStatus::AFFECTE => TaskStatus::AFFECTEE,
            DocumentStatus::EN_TRAITEMENT => TaskStatus::EN_COURS,
            DocumentStatus::TRANSMIS => TaskStatus::TRANSMISE,
            DocumentStatus::EN_ATTENTE_VALIDATION,
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU => TaskStatus::EN_VALIDATION_BUREAU,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION => TaskStatus::EN_VALIDATION_DIVISION,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => TaskStatus::EN_DECISION_DIRECTION,
            DocumentStatus::RETOURNE_CORRECTION => TaskStatus::RETOURNEE_CORRECTION,
            DocumentStatus::REJETE => TaskStatus::REJETEE,
            DocumentStatus::BLOQUE => TaskStatus::BLOQUEE,
            DocumentStatus::VALIDE => TaskStatus::TERMINEE,
            DocumentStatus::CLOTURE, DocumentStatus::ARCHIVE => TaskStatus::CLOTUREE,
            default => null,
        };
    }

    /**
     * Niveau hiérarchique courant (1 bureau, 2 division, 3 direction) ou 0.
     */
    public function hierarchicalLevel(DocumentStatus $status, int $niveauValidation = 0): int
    {
        return match ($status) {
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU => 1,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION => 2,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => 3,
            DocumentStatus::EN_ATTENTE_VALIDATION => max(1, min(3, $niveauValidation + 1)),
            default => 0,
        };
    }

    /**
     * Résout l’action métier « valider » vers la transition hiérarchique exacte.
     */
    public function resolveValidateAction(DocumentStatus $status, int $niveauValidation = 0): TransitionAction
    {
        return match ($status) {
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU => TransitionAction::VALIDER_BUREAU,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION => TransitionAction::VALIDER_DIVISION,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => TransitionAction::VALIDER_DIRECTION,
            DocumentStatus::EN_ATTENTE_VALIDATION => $niveauValidation >= 2
                ? TransitionAction::VALIDER_DIRECTION
                : ($niveauValidation >= 1 ? TransitionAction::VALIDER_DIVISION : TransitionAction::VALIDER_BUREAU),
            default => throw new BusinessRuleViolation('Aucune validation hiérarchique possible depuis ce statut.'),
        };
    }

    public function resolveReturnAction(DocumentStatus $status, int $niveauValidation = 0): TransitionAction
    {
        return match ($status) {
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU => TransitionAction::RETOURNER_BUREAU,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION => TransitionAction::RETOURNER_DIVISION,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => TransitionAction::RETOURNER_DIRECTION,
            DocumentStatus::EN_ATTENTE_VALIDATION => match ($this->hierarchicalLevel($status, $niveauValidation)) {
                2 => TransitionAction::RETOURNER_DIVISION,
                3 => TransitionAction::RETOURNER_DIRECTION,
                default => TransitionAction::RETOURNER_BUREAU,
            },
            default => TransitionAction::RETOURNER_CORRECTION,
        };
    }

    public function resolveRejectAction(DocumentStatus $status, int $niveauValidation = 0): TransitionAction
    {
        return match ($status) {
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU => TransitionAction::REJETER_BUREAU,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION => TransitionAction::REJETER_DIVISION,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => TransitionAction::REJETER_DIRECTION,
            DocumentStatus::EN_ATTENTE_VALIDATION => match ($this->hierarchicalLevel($status, $niveauValidation)) {
                2 => TransitionAction::REJETER_DIVISION,
                3 => TransitionAction::REJETER_DIRECTION,
                default => TransitionAction::REJETER_BUREAU,
            },
            default => TransitionAction::REJETER,
        };
    }

    /** @return list<DocumentStatus> */
    public function awaitingValidationStatuses(): array
    {
        return [
            DocumentStatus::EN_ATTENTE_VALIDATION,
            DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU,
            DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION,
            DocumentStatus::EN_ATTENTE_DECISION_DIRECTION,
        ];
    }
}
