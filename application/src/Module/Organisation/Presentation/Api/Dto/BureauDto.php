<?php

declare(strict_types=1);

namespace App\Module\Organisation\Presentation\Api\Dto;

use App\Module\Organisation\Domain\Entity\Bureau;

final readonly class BureauDto
{
    public function __construct(
        public string $publicId,
        public string $code,
        public string $nom,
        public bool $actif,
    ) {
    }

    public static function fromBureau(Bureau $bureau): self
    {
        return new self(
            publicId: $bureau->getPublicId(),
            code: $bureau->getCode(),
            nom: $bureau->getNom(),
            actif: $bureau->isActif(),
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'publicId' => $this->publicId,
            'code' => $this->code,
            'nom' => $this->nom,
            'actif' => $this->actif,
        ];
    }
}
