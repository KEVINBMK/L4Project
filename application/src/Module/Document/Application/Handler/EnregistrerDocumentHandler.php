<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Handler;

use App\Module\Document\Application\Service\RegisterDocumentService;
use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;

final class EnregistrerDocumentHandler
{
    public function __construct(private readonly RegisterDocumentService $registerDocumentService)
    {
    }

    public function __invoke(Document $document, User $actor): Document
    {
        if ($document->getBureauOrigine() === null && $document->getBureauCourant() !== null) {
            $document->setBureauOrigine($document->getBureauCourant());
        }

        return $this->registerDocumentService->register($document, $actor);
    }
}
