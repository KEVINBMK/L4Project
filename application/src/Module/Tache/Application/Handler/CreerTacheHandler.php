<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Handler;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Enum\TaskStatus;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Doctrine\ORM\EntityManagerInterface;

final class CreerTacheHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TacheRepository $tasks,
        private readonly RolePolicy $rolePolicy,
        private readonly HistoryFactory $historyFactory,
    ) {
    }

    public function __invoke(Document $document, Tache $task, User $actor): Tache
    {
        $this->rolePolicy->assertCanAssign($actor);
        if ($this->tasks->findOneBy(['document' => $document])) {
            throw new BusinessRuleViolation('Une tâche existe déjà pour ce document.');
        }
        if (!$task->getResponsableOfficiel() instanceof User) {
            throw new BusinessRuleViolation('Le responsable officiel est obligatoire.');
        }

        return $this->entityManager->wrapInTransaction(function () use ($document, $task, $actor): Tache {
            $task->setDocument($document)
                ->setCreateur($actor)
                ->setStatut(TaskStatus::CREEE);
            if ($task->getBureauResponsable() === null) {
                $task->setBureauResponsable($document->getBureauCourant());
            }
            $this->entityManager->persist($task);
            $this->entityManager->persist($this->historyFactory->create(
                $document,
                $actor,
                EventType::AFFECTATION,
                'Création de la tâche « '.$task->getTitre().' »',
                $document->getStatutCourant()->value,
                $document->getStatutCourant()->value,
                $task,
            ));

            return $task;
        });
    }
}
