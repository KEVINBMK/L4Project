<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Api\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class TaskCreateInputDto
{
    #[Assert\NotBlank]
    public string $documentId = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    public string $titre = '';

    #[Assert\Length(max: 5000)]
    public ?string $description = null;

    #[Assert\NotBlank]
    public string $responsableOfficielId = '';

    public ?string $executantReelId = null;

    #[Assert\Choice(choices: ['DELEGATION', 'ABSENCE', 'APPUI', 'URGENCE', 'REMPLACEMENT'])]
    public ?string $motifEcart = null;

    #[Assert\Choice(choices: ['BASSE', 'NORMALE', 'HAUTE', 'URGENTE'])]
    public string $priorite = 'NORMALE';

    public ?string $echeance = null;
}
