<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Dto;

use App\Shared\Domain\Enum\ConfidentialityLevel;
use App\Shared\Domain\Enum\DocumentStatus;
use DateTimeImmutable;
use Symfony\Component\HttpFoundation\Request;

final class DocumentSearchCriteria
{
    public function __construct(
        public readonly ?string $reference = null,
        public readonly ?string $objet = null,
        public readonly ?string $query = null,
        public readonly ?string $typeCode = null,
        public readonly ?string $statut = null,
        public readonly ?string $bureauOriginePublicId = null,
        public readonly ?string $bureauCourantPublicId = null,
        public readonly ?string $provenance = null,
        public readonly ?string $destination = null,
        public readonly ?string $confidentialite = null,
        public readonly ?DateTimeImmutable $dateReceptionMin = null,
        public readonly ?DateTimeImmutable $dateReceptionMax = null,
        public readonly ?DateTimeImmutable $dateEnregistrement = null,
        public readonly ?string $createurPublicId = null,
        public readonly ?string $responsablePublicId = null,
        public readonly ?string $executantPublicId = null,
        public readonly bool $includeArchives = false,
        public readonly ?string $quickFilter = null,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $du = $request->query->getString('date_reception_min');
        $au = $request->query->getString('date_reception_max');
        $enreg = $request->query->getString('date_enregistrement');

        return new self(
            reference: self::nullable($request->query->getString('reference')),
            objet: self::nullable($request->query->getString('objet')),
            query: self::nullable($request->query->getString('q')),
            typeCode: self::nullable($request->query->getString('type')),
            statut: self::nullable($request->query->getString('statut')),
            bureauOriginePublicId: self::nullable($request->query->getString('bureau_origine')),
            bureauCourantPublicId: self::nullable($request->query->getString('bureau') ?: $request->query->getString('bureau_courant')),
            provenance: self::nullable($request->query->getString('provenance')),
            destination: self::nullable($request->query->getString('destination')),
            confidentialite: self::nullable($request->query->getString('confidentialite')),
            dateReceptionMin: $du !== '' ? new DateTimeImmutable($du) : null,
            dateReceptionMax: $au !== '' ? new DateTimeImmutable($au) : null,
            dateEnregistrement: $enreg !== '' ? new DateTimeImmutable($enreg) : null,
            createurPublicId: self::nullable($request->query->getString('createur')),
            responsablePublicId: self::nullable($request->query->getString('responsable')),
            executantPublicId: self::nullable($request->query->getString('executant')),
            includeArchives: $request->query->getBoolean('archives'),
            quickFilter: self::nullable($request->query->getString('filtre')),
            page: max(1, $request->query->getInt('page', 1)),
            perPage: max(1, min(100, $request->query->getInt('per_page', 20))),
        );
    }

    /** @return array<string, scalar> */
    public function toQueryParams(): array
    {
        $params = array_filter([
            'reference' => $this->reference,
            'objet' => $this->objet,
            'q' => $this->query,
            'type' => $this->typeCode,
            'statut' => $this->statut,
            'bureau_origine' => $this->bureauOriginePublicId,
            'bureau' => $this->bureauCourantPublicId,
            'provenance' => $this->provenance,
            'destination' => $this->destination,
            'confidentialite' => $this->confidentialite,
            'date_reception_min' => $this->dateReceptionMin?->format('Y-m-d'),
            'date_reception_max' => $this->dateReceptionMax?->format('Y-m-d'),
            'date_enregistrement' => $this->dateEnregistrement?->format('Y-m-d'),
            'createur' => $this->createurPublicId,
            'responsable' => $this->responsablePublicId,
            'executant' => $this->executantPublicId,
            'filtre' => $this->quickFilter,
            'page' => $this->page > 1 ? $this->page : null,
        ], static fn ($v) => $v !== null && $v !== '');

        if ($this->includeArchives) {
            $params['archives'] = 1;
        }

        return $params;
    }

    public function resolvedStatuses(): ?array
    {
        if ($this->statut && DocumentStatus::tryFrom($this->statut)) {
            return [DocumentStatus::from($this->statut)];
        }

        return match ($this->quickFilter) {
            'actifs' => array_values(array_filter(
                DocumentStatus::cases(),
                static fn (DocumentStatus $s): bool => !$s->isTerminal() && $s !== DocumentStatus::ARCHIVE,
            )),
            'archives', 'archives_seules' => [DocumentStatus::ARCHIVE],
            'bloques' => [DocumentStatus::BLOQUE],
            'retournes' => [DocumentStatus::RETOURNE_CORRECTION],
            'rejetes' => [DocumentStatus::REJETE],
            'valides' => [DocumentStatus::VALIDE],
            'clotures' => [DocumentStatus::CLOTURE],
            default => null,
        };
    }

    public function resolvedConfidentiality(): ?ConfidentialityLevel
    {
        return $this->confidentialite ? ConfidentialityLevel::tryFrom(strtoupper($this->confidentialite)) : null;
    }

    private static function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
