<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Handler;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;

final class TransmettreTacheHandler
{
    public function __construct(
        private readonly DocumentTransitionService $transitions,
        private readonly TacheRepository $tasks,
    ) {
    }

    public function __invoke(Document $document, User $actor, ?string $observation = null): Document
    {
        $task = $this->tasks->findOneBy(['document' => $document]);
        if (!$task instanceof Tache) {
            throw new BusinessRuleViolation('Aucune tâche à transmettre.');
        }
        if ($task->getStatut() !== TaskStatus::EN_COURS) {
            throw new BusinessRuleViolation('La transmission n’est possible que depuis une tâche EN_COURS.');
        }

        return $this->transitions->apply(
            $document,
            TransitionAction::TRANSMETTRE,
            $actor,
            $task,
            null,
            $observation,
        );
    }
}
