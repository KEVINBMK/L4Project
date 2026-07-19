<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Api\Dto;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;

final class DocumentOutputDto
{
    /** @return array<string, mixed> */
    public static function fromDocument(Document $document, User $viewer, DocumentVisibilityService $visibility): array
    {
        $payload = [
            'id' => $document->getPublicId(),
            'reference' => $document->getReference(),
            'objet' => $document->getDesignation(),
            'designation' => $document->getDesignation(),
            'provenance' => $document->getProvenance(),
            'destination' => $document->getDestination(),
            'type' => $document->getTypeDocument()?->getCode(),
            'typeLibelle' => $document->getTypeDocument()?->getLibelle(),
            'bureauCourant' => $document->getBureauCourant()?->getCode(),
            'bureauOrigine' => $document->getBureauOrigine()?->getCode(),
            'statut' => $document->getStatutCourant()->value,
            'niveauValidation' => $document->getNiveauValidation(),
            'niveauConfidentialite' => $document->getNiveauConfidentialite()->value,
            'dateReception' => $document->getDateReception()->format('Y-m-d'),
            'creePar' => $document->getCreePar()?->getNomComplet(),
            'creeLe' => $document->getCreatedAt()->format(DATE_ATOM),
            'misAJourLe' => $document->getUpdatedAt()->format(DATE_ATOM),
        ];

        if ($visibility->canViewConfidential($viewer, $document)) {
            $payload['observation'] = $document->getObservation();
            $payload['confidentialAccess'] = true;
        }

        return $payload;
    }
}
