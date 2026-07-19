<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Document\Domain\Workflow\WorkflowStatusCorrespondence;
use App\Module\Notification\Application\Service\NotificationService;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Module\Validation\Domain\Entity\Validation;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Enum\ValidationDecision;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * Point d’entrée unique des transitions documentaires (Phase 2 + hiérarchie Phase 3).
 * Les contrôleurs ne doivent jamais appeler setStatut / setStatutCourant directement.
 */
final class DocumentTransitionService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        #[Autowire(service: 'state_machine.document_lifecycle')]
        private readonly WorkflowInterface $workflow,
        private readonly TacheRepository $taskRepository,
        private readonly RolePolicy $rolePolicy,
        private readonly HistoryFactory $historyFactory,
        private readonly NotificationService $notificationService,
        private readonly WorkflowStatusCorrespondence $correspondence,
    ) {
    }

    public function can(Document $document, TransitionAction $action): bool
    {
        try {
            $transition = $this->resolveTransition($document, $action);

            return $this->workflow->can($document, $transition);
        } catch (BusinessRuleViolation) {
            return false;
        }
    }

    public function apply(
        Document $document,
        TransitionAction $action,
        User $actor,
        ?Tache $task = null,
        ?string $motif = null,
        ?string $observation = null,
    ): Document {
        return $this->entityManager->wrapInTransaction(function () use ($document, $action, $actor, $task, $motif, $observation): Document {
            $task ??= $this->taskRepository->findOneBy(['document' => $document]);
            $action = $this->normalizeAction($document, $action);
            $this->assertBusinessPermission($document, $action, $actor, $task, $motif);

            $transition = $this->resolveTransition($document, $action);
            if (!$this->workflow->can($document, $transition)) {
                throw new BusinessRuleViolation(sprintf(
                    'Transition « %s » interdite depuis le statut « %s ».',
                    $action->value,
                    $document->getStatutCourant()->label(),
                ));
            }

            $oldStatus = $document->getStatutCourant();
            if ($action === TransitionAction::BLOQUER) {
                $document->setStatutAvantBlocage($oldStatus);
            }

            $this->workflow->apply($document, $transition);
            $this->synchroniseTaskAndValidation($document, $action, $actor, $task, $motif, $oldStatus);
            if ($action === TransitionAction::CLOTURER) {
                $document->cloturer();
            }
            if (str_starts_with($action->value, 'reprendre_')) {
                $document->setStatutAvantBlocage(null);
            }

            $this->assertDocumentTaskCoherence($document, $task);

            $history = $this->historyFactory->create(
                $document,
                $actor,
                $this->eventTypeFor($action),
                $this->labelFor($action),
                $oldStatus->value,
                $document->getStatutCourant()->value,
                $task,
                $motif,
                $observation,
            );
            $this->entityManager->persist($history);
            $this->notifyRelevantUser($document, $action, $task);
            $this->entityManager->persist($document);

            return $document;
        });
    }

    private function normalizeAction(Document $document, TransitionAction $action): TransitionAction
    {
        return match ($action) {
            TransitionAction::VALIDER_INTERMEDIAIRE, TransitionAction::VALIDER_FINAL => $this->correspondence->resolveValidateAction(
                $document->getStatutCourant(),
                $document->getNiveauValidation(),
            ),
            TransitionAction::RETOURNER_CORRECTION => $document->getStatutCourant()->isAwaitingHierarchicalValidation()
                ? $this->correspondence->resolveReturnAction($document->getStatutCourant(), $document->getNiveauValidation())
                : $action,
            TransitionAction::REJETER => $document->getStatutCourant()->isAwaitingHierarchicalValidation()
                ? $this->correspondence->resolveRejectAction($document->getStatutCourant(), $document->getNiveauValidation())
                : $action,
            TransitionAction::DEMANDER_VALIDATION => TransitionAction::SOUMETTRE_VALIDATION_BUREAU,
            default => $action,
        };
    }

    private function assertBusinessPermission(Document $document, TransitionAction $action, User $actor, ?Tache $task, ?string $motif): void
    {
        if (\in_array($action, [TransitionAction::AFFECTER, TransitionAction::METTRE_EN_ACTION], true)) {
            $this->rolePolicy->assertCanAssign($actor);
        } elseif (\in_array($action, [TransitionAction::DEMARRER_TRAITEMENT, TransitionAction::TRANSMETTRE, TransitionAction::CORRIGER], true)) {
            $this->rolePolicy->assertCanTreat($actor, $task?->getResponsableOfficiel(), $task?->getExecutantReel());
        } elseif (\in_array($action, [TransitionAction::DEMANDER_VALIDATION, TransitionAction::SOUMETTRE_VALIDATION_BUREAU], true)) {
            $this->rolePolicy->assertCanRequestValidation($actor, $task?->getResponsableOfficiel(), $task?->getExecutantReel());
        } elseif ($action->isHierarchicalValidation()) {
            $level = $this->correspondence->hierarchicalLevel($document->getStatutCourant(), $document->getNiveauValidation());
            if ($level < 1) {
                $level = max(1, $document->getNiveauValidation() + 1);
            }
            $this->rolePolicy->assertCanValidate($actor, $level);
        } elseif ($action === TransitionAction::BLOQUER) {
            $this->rolePolicy->assertCanBlock($actor);
        } elseif ($action === TransitionAction::REPRENDRE_AFFECTATION) {
            $this->rolePolicy->assertCanResumeAssignment($actor);
        } elseif ($action === TransitionAction::REPRENDRE_TRAITEMENT) {
            $this->rolePolicy->assertCanResumeTreatment($actor, $task?->getResponsableOfficiel(), $task?->getExecutantReel());
        } elseif ($action === TransitionAction::REPRENDRE_VALIDATION) {
            $this->rolePolicy->assertCanResumeValidation($actor, max(1, $document->getNiveauValidation() + 1));
        } elseif ($action === TransitionAction::CLOTURER) {
            $this->rolePolicy->assertCanClose($actor);
            if ($document->getStatutCourant() !== DocumentStatus::VALIDE) {
                throw new BusinessRuleViolation('La clôture n’est possible qu’après validation définitive.');
            }
        } elseif ($action === TransitionAction::ARCHIVER) {
            $this->rolePolicy->assertCanArchive($actor);
        }

        if ($action->requiresMotif() && trim((string) $motif) === '') {
            throw new BusinessRuleViolation('Un motif est obligatoire pour cette action.');
        }
    }

    private function resolveTransition(Document $document, TransitionAction $action): string
    {
        if ($action === TransitionAction::BLOQUER) {
            return match ($document->getStatutCourant()) {
                DocumentStatus::AFFECTE => 'bloquer_depuis_affecte',
                DocumentStatus::EN_TRAITEMENT, DocumentStatus::RETOURNE_CORRECTION => 'bloquer_depuis_traitement',
                DocumentStatus::TRANSMIS,
                DocumentStatus::EN_ATTENTE_VALIDATION,
                DocumentStatus::EN_ATTENTE_VALIDATION_BUREAU,
                DocumentStatus::EN_ATTENTE_VALIDATION_DIVISION,
                DocumentStatus::EN_ATTENTE_DECISION_DIRECTION => 'bloquer_depuis_validation',
                DocumentStatus::MIS_EN_ACTION => 'bloquer_depuis_mise_en_action',
                default => throw new BusinessRuleViolation('Le blocage n’est pas possible depuis ce statut.'),
            };
        }

        if (str_starts_with($action->value, 'reprendre_')) {
            return $action->value;
        }

        if ($action === TransitionAction::SOUMETTRE_DIRECTION) {
            return TransitionAction::VALIDER_DIVISION->value;
        }

        // Données Phase 2 encore en EN_ATTENTE_VALIDATION unique
        if ($document->getStatutCourant() === DocumentStatus::EN_ATTENTE_VALIDATION) {
            return match ($action) {
                TransitionAction::VALIDER_BUREAU, TransitionAction::VALIDER_INTERMEDIAIRE => 'valider_intermediaire',
                TransitionAction::VALIDER_DIVISION => 'valider_division_legacy',
                TransitionAction::VALIDER_DIRECTION, TransitionAction::VALIDER_FINAL => 'valider_final',
                TransitionAction::RETOURNER_BUREAU,
                TransitionAction::RETOURNER_DIVISION,
                TransitionAction::RETOURNER_DIRECTION,
                TransitionAction::RETOURNER_CORRECTION => 'retourner_correction',
                TransitionAction::REJETER_BUREAU,
                TransitionAction::REJETER_DIVISION,
                TransitionAction::REJETER_DIRECTION,
                TransitionAction::REJETER => 'rejeter',
                default => $action->value,
            };
        }

        return $action->value;
    }

    private function synchroniseTaskAndValidation(
        Document $document,
        TransitionAction $action,
        User $actor,
        ?Tache $task,
        ?string $motif,
        DocumentStatus $oldStatus,
    ): void {
        if ($task) {
            $expected = $this->correspondence->expectedTaskStatus($document->getStatutCourant());
            if ($expected !== null) {
                if (\in_array($action, [TransitionAction::DEMARRER_TRAITEMENT, TransitionAction::CORRIGER, TransitionAction::REPRENDRE_TRAITEMENT], true)) {
                    $task->demarrer();
                } elseif ($action === TransitionAction::TRANSMETTRE) {
                    $task->transmettre();
                } else {
                    $task->setStatut($expected);
                    if (\in_array($action, [TransitionAction::SOUMETTRE_VALIDATION_BUREAU, TransitionAction::DEMANDER_VALIDATION, TransitionAction::REPRENDRE_VALIDATION], true)) {
                        $task->markSubmittedForValidation();
                    }
                }
            }
            $this->entityManager->persist($task);
        }

        if ($action->isHierarchicalValidation() && \in_array($action, [
            TransitionAction::VALIDER_BUREAU,
            TransitionAction::VALIDER_DIVISION,
            TransitionAction::VALIDER_DIRECTION,
            TransitionAction::VALIDER_INTERMEDIAIRE,
            TransitionAction::VALIDER_FINAL,
            TransitionAction::RETOURNER_BUREAU,
            TransitionAction::RETOURNER_DIVISION,
            TransitionAction::RETOURNER_DIRECTION,
            TransitionAction::RETOURNER_CORRECTION,
            TransitionAction::REJETER_BUREAU,
            TransitionAction::REJETER_DIVISION,
            TransitionAction::REJETER_DIRECTION,
            TransitionAction::REJETER,
        ], true)) {
            $level = $this->correspondence->hierarchicalLevel($oldStatus, $document->getNiveauValidation());
            if ($level < 1) {
                $level = max(1, $document->getNiveauValidation() + 1);
            }
            $decision = match ($action) {
                TransitionAction::RETOURNER_BUREAU,
                TransitionAction::RETOURNER_DIVISION,
                TransitionAction::RETOURNER_DIRECTION,
                TransitionAction::RETOURNER_CORRECTION => ValidationDecision::RETOURNEE,
                TransitionAction::REJETER_BUREAU,
                TransitionAction::REJETER_DIVISION,
                TransitionAction::REJETER_DIRECTION,
                TransitionAction::REJETER => ValidationDecision::REJETEE,
                default => ValidationDecision::VALIDEE,
            };
            $validation = (new Validation())
                ->setDocument($document)
                ->setValidateur($actor)
                ->setNiveau($level)
                ->setDecision($decision)
                ->setMotif($motif);
            $this->entityManager->persist($validation);

            if ($decision === ValidationDecision::VALIDEE) {
                $document->setNiveauValidation($level);
            }
        }
    }

    private function assertDocumentTaskCoherence(Document $document, ?Tache $task): void
    {
        if (!$task instanceof Tache) {
            return;
        }
        $expected = $this->correspondence->expectedTaskStatus($document->getStatutCourant());
        if ($expected === null) {
            return;
        }
        // Tolérance legacy EN_ATTENTE_VALIDATION ↔ EN_VALIDATION_BUREAU
        $actual = $task->getStatut();
        if ($actual === $expected) {
            return;
        }
        if ($expected === TaskStatus::EN_VALIDATION_BUREAU && $actual === TaskStatus::EN_ATTENTE_VALIDATION) {
            return;
        }
        if ($actual !== $expected) {
            throw new BusinessRuleViolation(sprintf(
                'Incohérence Document/Tâche : document %s exige tâche %s (obtenu %s).',
                $document->getStatutCourant()->value,
                $expected->value,
                $actual->value,
            ));
        }
    }

    private function notifyRelevantUser(Document $document, TransitionAction $action, ?Tache $task): void
    {
        $recipient = match ($action) {
            TransitionAction::AFFECTER,
            TransitionAction::RETOURNER_BUREAU,
            TransitionAction::RETOURNER_DIVISION,
            TransitionAction::RETOURNER_DIRECTION,
            TransitionAction::RETOURNER_CORRECTION => $task?->getExecutantReel() ?? $task?->getResponsableOfficiel(),
            TransitionAction::BLOQUER => $task?->getResponsableOfficiel(),
            default => null,
        };
        if ($recipient) {
            $this->notificationService->notify(
                $recipient,
                'Mise à jour du dossier '.$document->getReference(),
                $this->labelFor($action).' — '.$document->getDesignation(),
                $action === TransitionAction::BLOQUER ? 'ALERTE' : 'INFO',
            );
        }
    }

    private function eventTypeFor(TransitionAction $action): EventType
    {
        return match ($action) {
            TransitionAction::METTRE_EN_ACTION => EventType::MISE_EN_ACTION,
            TransitionAction::AFFECTER => EventType::AFFECTATION,
            TransitionAction::DEMARRER_TRAITEMENT, TransitionAction::CORRIGER => EventType::TRAITEMENT,
            TransitionAction::TRANSMETTRE,
            TransitionAction::DEMANDER_VALIDATION,
            TransitionAction::SOUMETTRE_VALIDATION_BUREAU,
            TransitionAction::SOUMETTRE_DIRECTION => EventType::TRANSMISSION,
            TransitionAction::VALIDER_BUREAU,
            TransitionAction::VALIDER_DIVISION,
            TransitionAction::VALIDER_DIRECTION,
            TransitionAction::VALIDER_INTERMEDIAIRE,
            TransitionAction::VALIDER_FINAL => EventType::VALIDATION,
            TransitionAction::RETOURNER_BUREAU,
            TransitionAction::RETOURNER_DIVISION,
            TransitionAction::RETOURNER_DIRECTION,
            TransitionAction::RETOURNER_CORRECTION,
            TransitionAction::REJETER_BUREAU,
            TransitionAction::REJETER_DIVISION,
            TransitionAction::REJETER_DIRECTION,
            TransitionAction::REJETER => EventType::REJET,
            TransitionAction::BLOQUER => EventType::BLOCAGE,
            TransitionAction::CLOTURER => EventType::CLOTURE,
            TransitionAction::ARCHIVER => EventType::ARCHIVAGE,
            default => EventType::REPRISE,
        };
    }

    private function labelFor(TransitionAction $action): string
    {
        return match ($action) {
            TransitionAction::METTRE_EN_ACTION => 'Mise en action',
            TransitionAction::AFFECTER => 'Affectation de la tâche',
            TransitionAction::DEMARRER_TRAITEMENT => 'Démarrage du traitement',
            TransitionAction::TRANSMETTRE => 'Transmission du dossier',
            TransitionAction::DEMANDER_VALIDATION, TransitionAction::SOUMETTRE_VALIDATION_BUREAU => 'Soumission à la validation bureau',
            TransitionAction::VALIDER_BUREAU => 'Validation chef de bureau',
            TransitionAction::RETOURNER_BUREAU => 'Retour pour correction (bureau)',
            TransitionAction::REJETER_BUREAU => 'Rejet (bureau)',
            TransitionAction::VALIDER_DIVISION => 'Validation chef de division',
            TransitionAction::RETOURNER_DIVISION => 'Retour pour correction (division)',
            TransitionAction::REJETER_DIVISION => 'Rejet (division)',
            TransitionAction::SOUMETTRE_DIRECTION => 'Soumission à la direction',
            TransitionAction::VALIDER_DIRECTION, TransitionAction::VALIDER_FINAL => 'Décision finale de la directrice',
            TransitionAction::RETOURNER_DIRECTION => 'Retour pour correction (direction)',
            TransitionAction::REJETER_DIRECTION => 'Rejet (direction)',
            TransitionAction::VALIDER_INTERMEDIAIRE => 'Validation intermédiaire',
            TransitionAction::RETOURNER_CORRECTION => 'Retour pour correction',
            TransitionAction::CORRIGER => 'Reprise après correction',
            TransitionAction::REJETER => 'Rejet du dossier',
            TransitionAction::BLOQUER => 'Déclaration de blocage',
            TransitionAction::REPRENDRE_AFFECTATION, TransitionAction::REPRENDRE_TRAITEMENT, TransitionAction::REPRENDRE_VALIDATION => 'Reprise après blocage',
            TransitionAction::CLOTURER => 'Clôture du dossier',
            TransitionAction::ARCHIVER => 'Archivage du dossier',
        };
    }
}
