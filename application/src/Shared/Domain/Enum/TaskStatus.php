<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum TaskStatus: string
{
    case CREEE = 'CREEE';
    case AFFECTEE = 'AFFECTEE';
    case EN_COURS = 'EN_COURS';
    case TRANSMISE = 'TRANSMISE';
    case EN_ATTENTE_VALIDATION = 'EN_ATTENTE_VALIDATION';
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
            self::EN_ATTENTE_VALIDATION => 'En validation',
            self::RETOURNEE_CORRECTION => 'Retournée',
            self::REJETEE => 'Rejetée',
            self::BLOQUEE => 'Bloquée',
            self::TERMINEE => 'Terminée',
            self::CLOTUREE => 'Clôturée',
        };
    }
}
