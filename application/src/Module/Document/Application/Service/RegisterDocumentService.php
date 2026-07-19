<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Tracabilite\Application\Service\HistoryFactory;
use App\Shared\Domain\Enum\DocumentStatus;
use App\Shared\Domain\Enum\EventType;
use Doctrine\ORM\EntityManagerInterface;

final class RegisterDocumentService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ReferenceGenerator $referenceGenerator,
        private readonly RolePolicy $rolePolicy,
        private readonly HistoryFactory $historyFactory,
    ) {
    }

    public function register(Document $document, User $actor): Document
    {
        $this->rolePolicy->assertCanCreateDocument($actor);

        return $this->entityManager->wrapInTransaction(function () use ($document, $actor): Document {
            if ($document->getReference() === '') {
                $document->setReference($this->referenceGenerator->generate());
            }
            $document->setCreePar($actor)->setStatutCourant(DocumentStatus::ENREGISTRE);
            $this->entityManager->persist($document);
            $this->entityManager->persist($this->historyFactory->create(
                $document,
                $actor,
                EventType::RECEPTION,
                'Réception et enregistrement du document',
                null,
                DocumentStatus::ENREGISTRE->value,
            ));
            return $document;
        });
    }
}
