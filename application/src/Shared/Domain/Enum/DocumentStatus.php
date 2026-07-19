<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum DocumentStatus: string
{
    case RECU = 'RECU';
    case ENREGISTRE = 'ENREGISTRE';
    case MIS_EN_ACTION = 'MIS_EN_ACTION';
    case AFFECTE = 'AFFECTE';
    case EN_TRAITEMENT = 'EN_TRAITEMENT';
    case TRANSMIS = 'TRANSMIS';
    case EN_ATTENTE_VALIDATION = 'EN_ATTENTE_VALIDATION';
    case RETOURNE_CORRECTION = 'RETOURNE_CORRECTION';
    case REJETE = 'REJETE';
    case BLOQUE = 'BLOQUE';
    case VALIDE = 'VALIDE';
    case CLOTURE = 'CLOTURE';
    case ARCHIVE = 'ARCHIVE';

    public function label(): string
    {
        return match ($this) {
            self::RECU => 'Reçu',
            self::ENREGISTRE => 'Enregistré',
            self::MIS_EN_ACTION => 'Mis en action',
            self::AFFECTE => 'Affecté',
            self::EN_TRAITEMENT => 'En traitement',
            self::TRANSMIS => 'Transmis',
            self::EN_ATTENTE_VALIDATION => 'En validation',
            self::RETOURNE_CORRECTION => 'Retourné pour correction',
            self::REJETE => 'Rejeté',
            self::BLOQUE => 'Bloqué',
            self::VALIDE => 'Validé',
            self::CLOTURE => 'Clôturé',
            self::ARCHIVE => 'Archivé',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::RECU, self::ENREGISTRE => 'text-bg-secondary',
            self::MIS_EN_ACTION, self::AFFECTE, self::EN_TRAITEMENT => 'text-bg-primary',
            self::TRANSMIS, self::EN_ATTENTE_VALIDATION => 'text-bg-warning',
            self::RETOURNE_CORRECTION => 'text-bg-info',
            self::REJETE, self::BLOQUE => 'text-bg-danger',
            self::VALIDE => 'text-bg-success',
            self::CLOTURE, self::ARCHIVE => 'text-bg-dark',
        };
    }

    public function isTerminal(): bool
    {
        return \in_array($this, [self::CLOTURE, self::ARCHIVE], true);
    }
}
