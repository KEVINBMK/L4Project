<?php

declare(strict_types=1);

namespace App\Module\Tache\Presentation\Api\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class TaskAssignInputDto
{
    #[Assert\NotBlank]
    public string $responsableOfficielId = '';

    public ?string $executantReelId = null;

    #[Assert\Choice(choices: ['DELEGATION', 'ABSENCE', 'APPUI', 'URGENCE', 'REMPLACEMENT'])]
    public ?string $motifEcart = null;

    #[Assert\Choice(choices: ['BASSE', 'NORMALE', 'HAUTE', 'URGENTE'])]
    public string $priorite = 'NORMALE';

    public ?string $echeance = null;

    #[Assert\Length(max: 180)]
    public ?string $titre = null;

    #[Assert\Length(max: 5000)]
    public ?string $description = null;
}
