<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use App\Module\Document\Domain\Entity\Document;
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
    ) {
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
            $this->synchroniseTaskAndValidation($document, $action, $actor, $task, $motif);
            if ($action === TransitionAction::CLOTURER) {
                $document->cloturer();
            }
            if (str_starts_with($action->value, 'reprendre_')) {
                $document->setStatutAvantBlocage(null);
            }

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

    private function assertBusinessPermission(Document $document, TransitionAction $action, User $actor, ?Tache $task, ?string $motif): void
    {
        if (\in_array($action, [TransitionAction::AFFECTER, TransitionAction::METTRE_EN_ACTION], true)) {
            $this->rolePolicy->assertCanAssign($actor);
        } elseif (\in_array($action, [TransitionAction::DEMARRER_TRAITEMENT, TransitionAction::TRANSMETTRE, TransitionAction::CORRIGER], true)) {
            $this->rolePolicy->assertCanTreat($actor, $task?->getResponsableOfficiel(), $task?->getExecutantReel());
        } elseif ($action === TransitionAction::DEMANDER_VALIDATION) {
            $this->rolePolicy->assertCanRequestValidation($actor, $task?->getResponsableOfficiel(), $task?->getExecutantReel());
        } elseif (\in_array($action, [TransitionAction::VALIDER_INTERMEDIAIRE, TransitionAction::VALIDER_FINAL, TransitionAction::RETOURNER_CORRECTION, TransitionAction::REJETER], true)) {
            $this->rolePolicy->assertCanValidate($actor, max(1, $document->getNiveauValidation() + 1));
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
        } elseif ($action === TransitionAction::ARCHIVER) {
            $this->rolePolicy->assertCanArchive($actor);
        }

        if (\in_array($action, [TransitionAction::RETOURNER_CORRECTION, TransitionAction::REJETER, TransitionAction::BLOQUER], true) && trim((string) $motif) === '') {
            throw new BusinessRuleViolation('Un motif est obligatoire pour cette action.');
        }
    }

    private function resolveTransition(Document $document, TransitionAction $action): string
    {
        if ($action !== TransitionAction::BLOQUER && !str_starts_with($action->value, 'reprendre_')) {
            return $action->value;
        }
        if ($action === TransitionAction::BLOQUER) {
            return match ($document->getStatutCourant()) {
                DocumentStatus::AFFECTE => 'bloquer_depuis_affecte',
                DocumentStatus::EN_TRAITEMENT, DocumentStatus::RETOURNE_CORRECTION => 'bloquer_depuis_traitement',
                DocumentStatus::TRANSMIS, DocumentStatus::EN_ATTENTE_VALIDATION => 'bloquer_depuis_validation',
                DocumentStatus::MIS_EN_ACTION => 'bloquer_depuis_mise_en_action',
                default => throw new BusinessRuleViolation('Le blocage n’est pas possible depuis ce statut.'),
            };
        }
        return $action->value;
    }

    private function synchroniseTaskAndValidation(Document $document, TransitionAction $action, User $actor, ?Tache $task, ?string $motif): void
    {
        if ($task) {
            match ($action) {
                TransitionAction::AFFECTER => $task->setStatut(TaskStatus::AFFECTEE),
                TransitionAction::DEMARRER_TRAITEMENT, TransitionAction::CORRIGER, TransitionAction::REPRENDRE_TRAITEMENT => $task->demarrer(),
                TransitionAction::TRANSMETTRE => $task->transmettre(),
                TransitionAction::DEMANDER_VALIDATION, TransitionAction::REPRENDRE_VALIDATION => $task->demanderValidation(),
                TransitionAction::RETOURNER_CORRECTION => $task->setStatut(TaskStatus::RETOURNEE_CORRECTION),
                TransitionAction::REJETER => $task->setStatut(TaskStatus::REJETEE),
                TransitionAction::BLOQUER => $task->setStatut(TaskStatus::BLOQUEE),
                TransitionAction::VALIDER_FINAL => $task->setStatut(TaskStatus::TERMINEE),
                TransitionAction::CLOTURER => $task->setStatut(TaskStatus::CLOTUREE),
                default => null,
            };
            $this->entityManager->persist($task);
        }

        if (\in_array($action, [TransitionAction::VALIDER_INTERMEDIAIRE, TransitionAction::VALIDER_FINAL, TransitionAction::RETOURNER_CORRECTION, TransitionAction::REJETER], true)) {
            $level = max(1, $document->getNiveauValidation() + 1);
            $decision = match ($action) {
                TransitionAction::RETOURNER_CORRECTION => ValidationDecision::RETOURNEE,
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

    private function notifyRelevantUser(Document $document, TransitionAction $action, ?Tache $task): void
    {
        $recipient = match ($action) {
            TransitionAction::AFFECTER, TransitionAction::RETOURNER_CORRECTION => $task?->getExecutantReel() ?? $task?->getResponsableOfficiel(),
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
            TransitionAction::TRANSMETTRE, TransitionAction::DEMANDER_VALIDATION => EventType::TRANSMISSION,
            TransitionAction::VALIDER_INTERMEDIAIRE, TransitionAction::VALIDER_FINAL => EventType::VALIDATION,
            TransitionAction::RETOURNER_CORRECTION, TransitionAction::REJETER => EventType::REJET,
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
            TransitionAction::DEMANDER_VALIDATION => 'Demande de validation',
            TransitionAction::VALIDER_INTERMEDIAIRE => 'Validation intermédiaire',
            TransitionAction::VALIDER_FINAL => 'Validation finale',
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
