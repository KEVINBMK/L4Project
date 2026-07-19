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
    /** @deprecated Conservé pour données Phase 2 ; préférer EN_ATTENTE_VALIDATION_BUREAU|DIVISION|DIRECTION */
    case EN_ATTENTE_VALIDATION = 'EN_ATTENTE_VALIDATION';
    case EN_ATTENTE_VALIDATION_BUREAU = 'EN_ATTENTE_VALIDATION_BUREAU';
    case EN_ATTENTE_VALIDATION_DIVISION = 'EN_ATTENTE_VALIDATION_DIVISION';
    case EN_ATTENTE_DECISION_DIRECTION = 'EN_ATTENTE_DECISION_DIRECTION';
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
            self::EN_ATTENTE_VALIDATION => 'En validation (legacy)',
            self::EN_ATTENTE_VALIDATION_BUREAU => 'En validation bureau',
            self::EN_ATTENTE_VALIDATION_DIVISION => 'En validation division',
            self::EN_ATTENTE_DECISION_DIRECTION => 'En décision direction',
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
            self::TRANSMIS,
            self::EN_ATTENTE_VALIDATION,
            self::EN_ATTENTE_VALIDATION_BUREAU,
            self::EN_ATTENTE_VALIDATION_DIVISION,
            self::EN_ATTENTE_DECISION_DIRECTION => 'text-bg-warning',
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

    public function isAwaitingHierarchicalValidation(): bool
    {
        return \in_array($this, [
            self::EN_ATTENTE_VALIDATION,
            self::EN_ATTENTE_VALIDATION_BUREAU,
            self::EN_ATTENTE_VALIDATION_DIVISION,
            self::EN_ATTENTE_DECISION_DIRECTION,
        ], true);
    }
}
