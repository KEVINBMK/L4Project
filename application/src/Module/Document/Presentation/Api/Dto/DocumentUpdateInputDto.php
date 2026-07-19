<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Api\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class DocumentUpdateInputDto
{
    #[Assert\Length(max: 255)]
    public ?string $objet = null;

    #[Assert\Length(max: 180)]
    public ?string $provenance = null;

    #[Assert\Length(max: 180)]
    public ?string $destination = null;

    #[Assert\Date]
    public ?string $dateReception = null;

    public ?string $typeCode = null;

    public ?string $bureauCourantId = null;

    public ?string $bureauOrigineId = null;

    #[Assert\Choice(choices: ['PUBLIC', 'INTERNE', 'RESTREINT', 'CONFIDENTIEL'])]
    public ?string $niveauConfidentialite = null;

    #[Assert\Length(max: 5000)]
    public ?string $observation = null;
}
