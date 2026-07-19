<?php

declare(strict_types=1);

namespace App\Module\Tache\Application\Dto;

use App\Shared\Domain\Enum\Priority;
use App\Shared\Domain\Enum\TaskStatus;
use DateTimeImmutable;
use Symfony\Component\HttpFoundation\Request;

final class TaskSearchCriteria
{
    public function __construct(
        public readonly ?string $titre = null,
        public readonly ?string $documentPublicId = null,
        public readonly ?string $documentReference = null,
        public readonly ?string $statut = null,
        public readonly ?string $priorite = null,
        public readonly ?string $bureauPublicId = null,
        public readonly ?string $responsablePublicId = null,
        public readonly ?string $executantPublicId = null,
        public readonly ?string $createurPublicId = null,
        public readonly ?DateTimeImmutable $echeanceMin = null,
        public readonly ?DateTimeImmutable $echeanceMax = null,
        public readonly bool $enRetard = false,
        public readonly ?string $quickFilter = null,
        public readonly int $page = 1,
        public readonly int $perPage = 20,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $min = $request->query->getString('echeance_min');
        $max = $request->query->getString('echeance_max');

        return new self(
            titre: self::nullable($request->query->getString('titre')),
            documentPublicId: self::nullable($request->query->getString('document')),
            documentReference: self::nullable($request->query->getString('reference')),
            statut: self::nullable($request->query->getString('statut')),
            priorite: self::nullable($request->query->getString('priorite')),
            bureauPublicId: self::nullable($request->query->getString('bureau')),
            responsablePublicId: self::nullable($request->query->getString('responsable')),
            executantPublicId: self::nullable($request->query->getString('executant')),
            createurPublicId: self::nullable($request->query->getString('createur')),
            echeanceMin: $min !== '' ? new DateTimeImmutable($min) : null,
            echeanceMax: $max !== '' ? new DateTimeImmutable($max) : null,
            enRetard: $request->query->getBoolean('en_retard') || $request->query->getString('filtre') === 'en_retard',
            quickFilter: self::nullable($request->query->getString('filtre')),
            page: max(1, $request->query->getInt('page', 1)),
            perPage: max(1, min(100, $request->query->getInt('per_page', 20))),
        );
    }

    /** @return array<string, scalar> */
    public function toQueryParams(): array
    {
        $params = array_filter([
            'titre' => $this->titre,
            'document' => $this->documentPublicId,
            'reference' => $this->documentReference,
            'statut' => $this->statut,
            'priorite' => $this->priorite,
            'bureau' => $this->bureauPublicId,
            'responsable' => $this->responsablePublicId,
            'executant' => $this->executantPublicId,
            'createur' => $this->createurPublicId,
            'echeance_min' => $this->echeanceMin?->format('Y-m-d'),
            'echeance_max' => $this->echeanceMax?->format('Y-m-d'),
            'filtre' => $this->quickFilter,
            'page' => $this->page > 1 ? $this->page : null,
        ], static fn ($v) => $v !== null && $v !== '');

        if ($this->enRetard && $this->quickFilter !== 'en_retard') {
            $params['en_retard'] = 1;
        }

        return $params;
    }

    public function resolvedPriority(): ?Priority
    {
        return $this->priorite ? Priority::tryFrom(strtoupper($this->priorite)) : null;
    }

    /** @return list<TaskStatus>|null */
    public function resolvedStatuses(): ?array
    {
        if ($this->statut && TaskStatus::tryFrom($this->statut)) {
            return [TaskStatus::from($this->statut)];
        }

        return match ($this->quickFilter) {
            'non_affectee' => [TaskStatus::CREEE],
            'en_cours' => [TaskStatus::EN_COURS],
            'transmise' => [TaskStatus::TRANSMISE],
            'en_validation' => [
                TaskStatus::EN_ATTENTE_VALIDATION,
                TaskStatus::EN_VALIDATION_BUREAU,
                TaskStatus::EN_VALIDATION_DIVISION,
                TaskStatus::EN_DECISION_DIRECTION,
            ],
            'retournee' => [TaskStatus::RETOURNEE_CORRECTION],
            'bloquee' => [TaskStatus::BLOQUEE],
            'terminee' => [TaskStatus::TERMINEE, TaskStatus::CLOTUREE],
            default => null,
        };
    }

    private static function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
