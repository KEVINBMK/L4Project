<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Api\Dto;

use App\Module\Tache\Domain\Entity\Tache;

final class TaskOutputDto
{
    /** @return array<string, mixed> */
    public static function fromTask(Tache $task): array
    {
        return [
            'id' => $task->getPublicId(),
            'documentId' => $task->getDocument()?->getPublicId(),
            'reference' => $task->getDocument()?->getReference(),
            'titre' => $task->getTitre(),
            'description' => $task->getDescription(),
            'statut' => $task->getStatut()->value,
            'priorite' => $task->getPriorite()->value,
            'echeance' => $task->getEcheance()?->format(DATE_ATOM),
            'bureauResponsable' => $task->getBureauResponsable()?->getCode(),
            'responsableOfficiel' => $task->getResponsableOfficiel()?->getNomComplet(),
            'responsableOfficielId' => $task->getResponsableOfficiel()?->getPublicId(),
            'executantReel' => $task->getExecutantReel()?->getNomComplet(),
            'executantReelId' => $task->getExecutantReel()?->getPublicId(),
            'motifEcart' => $task->getMotifEcart()?->value,
            'demarreeLe' => $task->getDemarreeLe()?->format(DATE_ATOM),
            'transmiseLe' => $task->getTransmiseLe()?->format(DATE_ATOM),
            'creeLe' => $task->getCreatedAt()->format(DATE_ATOM),
        ];
    }
}
