<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Handler;

use App\Module\Document\Application\Service\DocumentTransitionService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Application\Service\AssignTaskService;
use App\Module\Tache\Domain\Entity\Tache;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Enum\TransitionAction;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Doctrine\ORM\EntityManagerInterface;

final class AffecterTacheHandler
{
    public function __construct(
        private readonly AssignTaskService $assignTaskService,
        private readonly TacheRepository $tasks,
        private readonly EntityManagerInterface $entityManager,
        private readonly HistoryFactory $historyFactory,
        private readonly DocumentTransitionService $transitions,
    ) {
    }

    public function __invoke(Document $document, Tache $task, User $actor): Tache
    {
        $existing = $this->tasks->findOneBy(['document' => $document]);
        $previousActual = $existing?->getExecutantReel();
        $previousOfficial = $existing?->getResponsableOfficiel();

        if ($actor->hasRoleCode('ROLE_CHEF_BUREAU')) {
            $bureau = $actor->getBureau();
            $official = $task->getResponsableOfficiel();
            $actual = $task->getExecutantReel();
            if ($bureau && $official && $official->getBureau()?->getId() !== $bureau->getId()) {
                throw new BusinessRuleViolation('Le responsable officiel doit appartenir au bureau du chef.');
            }
            if ($bureau && $actual && $actual->getBureau()?->getId() !== $bureau->getId()) {
                throw new BusinessRuleViolation('L’exécutant réel doit appartenir au bureau du chef.');
            }
        }

        if ($document->getStatutCourant() === DocumentStatus::ENREGISTRE) {
            $this->transitions->apply($document, TransitionAction::METTRE_EN_ACTION, $actor, null);
        }

        $task->setDocument($document);
        $task->setCreateur($task->getCreateur() ?? $actor);
        $assigned = $this->assignTaskService->assign($document, $task, $actor);

        if ($previousActual instanceof User && $assigned->getExecutantReel() instanceof User
            && $previousActual->getId() !== $assigned->getExecutantReel()->getId()) {
            $this->entityManager->persist($this->historyFactory->create(
                $document,
                $actor,
                EventType::AFFECTATION,
                sprintf(
                    'Réaffectation : exécutant %s → %s (responsable officiel %s)',
                    $previousActual->getNomComplet(),
                    $assigned->getExecutantReel()->getNomComplet(),
                    $assigned->getResponsableOfficiel()?->getNomComplet() ?? 'Non renseigné',
                ),
                $document->getStatutCourant()->value,
                $document->getStatutCourant()->value,
                $assigned,
                $assigned->getMotifEcart()?->value,
            ));
            $this->entityManager->flush();
        } elseif ($previousOfficial instanceof User && $assigned->getResponsableOfficiel() instanceof User
            && $previousOfficial->getId() !== $assigned->getResponsableOfficiel()->getId()) {
            $this->entityManager->persist($this->historyFactory->create(
                $document,
                $actor,
                EventType::AFFECTATION,
                sprintf(
                    'Réaffectation : responsable officiel %s → %s',
                    $previousOfficial->getNomComplet(),
                    $assigned->getResponsableOfficiel()->getNomComplet(),
                ),
                $document->getStatutCourant()->value,
                $document->getStatutCourant()->value,
                $assigned,
            ));
            $this->entityManager->flush();
        }

        return $assigned;
    }
}
