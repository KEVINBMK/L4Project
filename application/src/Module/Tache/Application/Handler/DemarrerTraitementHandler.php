<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Handler;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;

final class DemarrerTraitementHandler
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
            throw new BusinessRuleViolation('Aucune tâche à démarrer pour ce document.');
        }
        if ($task->getExecutantReel() === null) {
            $task->setExecutantReel($actor);
        }

        return $this->transitions->apply(
            $document,
            TransitionAction::DEMARRER_TRAITEMENT,
            $actor,
            $task,
            null,
            $observation,
        );
    }
}
