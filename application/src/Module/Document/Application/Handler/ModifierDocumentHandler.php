<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Handler;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Shared\Domain\Enum\EventType;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use Doctrine\ORM\EntityManagerInterface;

final class ModifierDocumentHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DocumentVisibilityService $visibility,
        private readonly HistoryFactory $historyFactory,
    ) {
    }

    public function __invoke(Document $document, User $actor): Document
    {
        if (!$this->visibility->canEditMetadata($actor, $document)) {
            throw new BusinessRuleViolation('Modification des métadonnées non autorisée.');
        }

        return $this->entityManager->wrapInTransaction(function () use ($document, $actor): Document {
            $this->entityManager->persist($document);
            $this->entityManager->persist($this->historyFactory->create(
                $document,
                $actor,
                EventType::RECEPTION,
                'Mise à jour des métadonnées du document',
                $document->getStatutCourant()->value,
                $document->getStatutCourant()->value,
            ));

            return $document;
        });
    }
}
