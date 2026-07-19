<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Service;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Doctrine\ORM\EntityManagerInterface;

final class AssignTaskService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TacheRepository $repository,
        private readonly RolePolicy $rolePolicy,
        private readonly DocumentTransitionService $transitionService,
    ) {
    }

    public function assign(Document $document, Tache $task, User $actor): Tache
    {
        $this->rolePolicy->assertCanAssign($actor);
        $existing = $this->repository->findOneBy(['document' => $document]);
        if ($existing instanceof Tache && $existing !== $task) {
            $task = $existing;
        }

        $official = $task->getResponsableOfficiel();
        $actual = $task->getExecutantReel();
        if (!$official instanceof User) {
            throw new BusinessRuleViolation('Le responsable officiel est obligatoire.');
        }
        if (!$official->isActif() || ($actual instanceof User && !$actual->isActif())) {
            throw new BusinessRuleViolation('Une tâche ne peut être affectée qu’à un utilisateur actif.');
        }
        if ($actual instanceof User && $actual !== $official && $task->getMotifEcart() === null) {
            throw new BusinessRuleViolation('Le motif de l’écart est obligatoire lorsque l’exécutant réel diffère du responsable officiel.');
        }
        if ($actual === null || $actual === $official) {
            $task->setMotifEcart(null);
        }

        $task->setDocument($document)->setStatut(TaskStatus::AFFECTEE);
        $this->entityManager->persist($task);
        $this->transitionService->apply($document, TransitionAction::AFFECTER, $actor, $task);
        return $task;
    }
}
