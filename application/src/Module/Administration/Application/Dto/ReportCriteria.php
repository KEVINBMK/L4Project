<?php

declare(strict_types=1);

namespace App\Module\Administration\Application\Dto;

use DateTimeImmutable;
use Symfony\Component\HttpFoundation\Request;

final class ReportCriteria
{
    public function __construct(
        public readonly DateTimeImmutable $du,
        public readonly DateTimeImmutable $au,
        public readonly ?string $bureauPublicId = null,
        public readonly ?string $typeCode = null,
        public readonly ?string $statut = null,
        public readonly ?string $priorite = null,
        public readonly ?string $niveauValidation = null,
        public readonly ?string $utilisateurPublicId = null,
        public readonly bool $includeArchives = false,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $now = new DateTimeImmutable('today');
        $defaultDu = $now->modify('first day of this month');
        $defaultAu = $now->modify('last day of this month');
        $du = $request->query->getString('du');
        $au = $request->query->getString('au');

        return new self(
            du: $du !== '' ? new DateTimeImmutable($du) : $defaultDu,
            au: $au !== '' ? new DateTimeImmutable($au) : $defaultAu,
            bureauPublicId: self::nullable($request->query->getString('bureau')),
            typeCode: self::nullable($request->query->getString('type')),
            statut: self::nullable($request->query->getString('statut')),
            priorite: self::nullable($request->query->getString('priorite')),
            niveauValidation: self::nullable($request->query->getString('niveau_validation')),
            utilisateurPublicId: self::nullable($request->query->getString('utilisateur')),
            includeArchives: $request->query->getBoolean('archives'),
        );
    }

    /** @return array<string, scalar> */
    public function toQueryParams(): array
    {
        $params = [
            'du' => $this->du->format('Y-m-d'),
            'au' => $this->au->format('Y-m-d'),
        ];
        foreach ([
            'bureau' => $this->bureauPublicId,
            'type' => $this->typeCode,
            'statut' => $this->statut,
            'priorite' => $this->priorite,
            'niveau_validation' => $this->niveauValidation,
            'utilisateur' => $this->utilisateurPublicId,
        ] as $key => $value) {
            if ($value) {
                $params[$key] = $value;
            }
        }
        if ($this->includeArchives) {
            $params['archives'] = 1;
        }

        return $params;
    }

    private static function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
