<?php

declare(strict_types=1);

namespace App\Module\Notification\Domain\Enum;

use InvalidArgumentException;

/**
 * Types de notifications internes SYSTRA.
 *
 * Compatibilité Phase 3 :
 * - INFO   → message générique (conservé pour les lignes déjà persistées)
 * - ALERTE → alerte générique (souvent équivalent métier à DOSSIER_BLOQUE)
 */
enum NotificationType: string
{
    /** @deprecated Conservé pour compatibilité des données Phase 3 */
    case INFO = 'INFO';
    /** @deprecated Conservé pour compatibilité des données Phase 3 */
    case ALERTE = 'ALERTE';

    case TACHE_AFFECTEE = 'TACHE_AFFECTEE';
    case TACHE_REAFFECTEE = 'TACHE_REAFFECTEE';
    case TACHE_TRANSMISE = 'TACHE_TRANSMISE';
    case VALIDATION_BUREAU_REQUISE = 'VALIDATION_BUREAU_REQUISE';
    case VALIDATION_DIVISION_REQUISE = 'VALIDATION_DIVISION_REQUISE';
    case DECISION_DIRECTION_REQUISE = 'DECISION_DIRECTION_REQUISE';
    case DOSSIER_RETOURNE = 'DOSSIER_RETOURNE';
    case DOSSIER_REJETE = 'DOSSIER_REJETE';
    case DOSSIER_BLOQUE = 'DOSSIER_BLOQUE';
    case DOSSIER_DEBLOQUE = 'DOSSIER_DEBLOQUE';
    case DOSSIER_VALIDE = 'DOSSIER_VALIDE';
    case DOSSIER_CLOTURE = 'DOSSIER_CLOTURE';
    case DOSSIER_ARCHIVE = 'DOSSIER_ARCHIVE';

    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Information',
            self::ALERTE => 'Alerte',
            self::TACHE_AFFECTEE => 'Tâche affectée',
            self::TACHE_REAFFECTEE => 'Tâche réaffectée',
            self::TACHE_TRANSMISE => 'Tâche transmise',
            self::VALIDATION_BUREAU_REQUISE => 'Validation bureau requise',
            self::VALIDATION_DIVISION_REQUISE => 'Validation division requise',
            self::DECISION_DIRECTION_REQUISE => 'Décision direction requise',
            self::DOSSIER_RETOURNE => 'Dossier retourné',
            self::DOSSIER_REJETE => 'Dossier rejeté',
            self::DOSSIER_BLOQUE => 'Dossier bloqué',
            self::DOSSIER_DEBLOQUE => 'Dossier débloqué',
            self::DOSSIER_VALIDE => 'Dossier validé',
            self::DOSSIER_CLOTURE => 'Dossier clôturé',
            self::DOSSIER_ARCHIVE => 'Dossier archivé',
        };
    }

    public function categorie(): string
    {
        return match ($this) {
            self::INFO, self::ALERTE => 'generique',
            self::TACHE_AFFECTEE, self::TACHE_REAFFECTEE, self::TACHE_TRANSMISE => 'tache',
            self::VALIDATION_BUREAU_REQUISE,
            self::VALIDATION_DIVISION_REQUISE,
            self::DECISION_DIRECTION_REQUISE => 'validation',
            self::DOSSIER_RETOURNE,
            self::DOSSIER_REJETE,
            self::DOSSIER_BLOQUE,
            self::DOSSIER_DEBLOQUE,
            self::DOSSIER_VALIDE,
            self::DOSSIER_CLOTURE,
            self::DOSSIER_ARCHIVE => 'dossier',
        };
    }

    public function estUrgente(): bool
    {
        return match ($this) {
            self::ALERTE,
            self::DOSSIER_BLOQUE,
            self::DOSSIER_REJETE,
            self::VALIDATION_BUREAU_REQUISE,
            self::VALIDATION_DIVISION_REQUISE,
            self::DECISION_DIRECTION_REQUISE => true,
            default => false,
        };
    }

    public static function fromCode(string|self $type): self
    {
        if ($type instanceof self) {
            return $type;
        }

        $normalized = strtoupper(trim($type));
        $resolved = self::tryFrom($normalized);
        if ($resolved === null) {
            throw new InvalidArgumentException(sprintf('Type de notification inconnu : "%s".', $type));
        }

        return $resolved;
    }
}
