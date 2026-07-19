<?php

declare(strict_types=1);

namespace App\Module\Document\Presentation\Api\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class DocumentCreateInputDto
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $objet = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    public string $provenance = '';

    #[Assert\NotBlank]
    #[Assert\Length(max: 180)]
    public string $destination = '';

    #[Assert\NotBlank]
    #[Assert\Date]
    public string $dateReception = '';

    #[Assert\NotBlank]
    public string $typeCode = '';

    #[Assert\NotBlank]
    public string $bureauCourantId = '';

    public ?string $bureauOrigineId = null;

    #[Assert\Choice(choices: ['PUBLIC', 'INTERNE', 'RESTREINT', 'CONFIDENTIEL'])]
    public string $niveauConfidentialite = 'INTERNE';

    #[Assert\Length(max: 5000)]
    public ?string $observation = null;
}
