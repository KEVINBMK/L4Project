<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum TaskStatus: string
{
    case CREEE = 'CREEE';
    case AFFECTEE = 'AFFECTEE';
    case EN_COURS = 'EN_COURS';
    case TRANSMISE = 'TRANSMISE';
    /** @deprecated Préférer EN_VALIDATION_BUREAU|DIVISION|DIRECTION */
    case EN_ATTENTE_VALIDATION = 'EN_ATTENTE_VALIDATION';
    case EN_VALIDATION_BUREAU = 'EN_VALIDATION_BUREAU';
    case EN_VALIDATION_DIVISION = 'EN_VALIDATION_DIVISION';
    case EN_DECISION_DIRECTION = 'EN_DECISION_DIRECTION';
    case RETOURNEE_CORRECTION = 'RETOURNEE_CORRECTION';
    case REJETEE = 'REJETEE';
    case BLOQUEE = 'BLOQUEE';
    case TERMINEE = 'TERMINEE';
    case CLOTUREE = 'CLOTUREE';

    public function label(): string
    {
        return match ($this) {
            self::CREEE => 'Créée',
            self::AFFECTEE => 'Affectée',
            self::EN_COURS => 'En cours',
            self::TRANSMISE => 'Transmise',
            self::EN_ATTENTE_VALIDATION => 'En validation (legacy)',
            self::EN_VALIDATION_BUREAU => 'En validation bureau',
            self::EN_VALIDATION_DIVISION => 'En validation division',
            self::EN_DECISION_DIRECTION => 'En décision direction',
            self::RETOURNEE_CORRECTION => 'Retournée',
            self::REJETEE => 'Rejetée',
            self::BLOQUEE => 'Bloquée',
            self::TERMINEE => 'Terminée',
            self::CLOTUREE => 'Clôturée',
        };
    }

    public function isAwaitingHierarchicalValidation(): bool
    {
        return \in_array($this, [
            self::EN_ATTENTE_VALIDATION,
            self::EN_VALIDATION_BUREAU,
            self::EN_VALIDATION_DIVISION,
            self::EN_DECISION_DIRECTION,
        ], true);
    }

    public function isTerminal(): bool
    {
        return \in_array($this, [
            self::TERMINEE,
            self::CLOTUREE,
            self::REJETEE,
        ], true);
    }

    /** Statuts encore suivis pour le calcul des retards. */
    public static function nonTerminalCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            static fn (self $status): bool => !$status->isTerminal(),
        ));
    }

    /** @return list<string> */
    public static function nonTerminalValues(): array
    {
        return array_map(
            static fn (self $status): string => $status->value,
            self::nonTerminalCases(),
        );
    }
}
