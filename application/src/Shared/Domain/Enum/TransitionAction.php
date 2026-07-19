<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum TransitionAction: string
{
    case METTRE_EN_ACTION = 'mettre_en_action';
    case AFFECTER = 'affecter';
    case DEMARRER_TRAITEMENT = 'demarrer_traitement';
    case TRANSMETTRE = 'transmettre';
    /** @deprecated Alias métier de SOUMETTRE_VALIDATION_BUREAU */
    case DEMANDER_VALIDATION = 'demander_validation';
    case SOUMETTRE_VALIDATION_BUREAU = 'soumettre_validation_bureau';
    case VALIDER_BUREAU = 'valider_bureau';
    case RETOURNER_BUREAU = 'retourner_bureau';
    case REJETER_BUREAU = 'rejeter_bureau';
    case VALIDER_DIVISION = 'valider_division';
    case RETOURNER_DIVISION = 'retourner_division';
    case REJETER_DIVISION = 'rejeter_division';
    case SOUMETTRE_DIRECTION = 'soumettre_direction';
    case VALIDER_DIRECTION = 'valider_direction';
    case RETOURNER_DIRECTION = 'retourner_direction';
    case REJETER_DIRECTION = 'rejeter_direction';
    /** @deprecated Remplacé par VALIDER_BUREAU / VALIDER_DIVISION selon le statut */
    case VALIDER_INTERMEDIAIRE = 'valider_intermediaire';
    /** @deprecated Remplacé par VALIDER_DIRECTION */
    case VALIDER_FINAL = 'valider_final';
    case RETOURNER_CORRECTION = 'retourner_correction';
    case CORRIGER = 'corriger';
    case REJETER = 'rejeter';
    case BLOQUER = 'bloquer';
    case REPRENDRE_AFFECTATION = 'reprendre_affectation';
    case REPRENDRE_TRAITEMENT = 'reprendre_traitement';
    case REPRENDRE_VALIDATION = 'reprendre_validation';
    case CLOTURER = 'cloturer';
    case ARCHIVER = 'archiver';

    public function requiresMotif(): bool
    {
        return \in_array($this, [
            self::RETOURNER_BUREAU,
            self::RETOURNER_DIVISION,
            self::RETOURNER_DIRECTION,
            self::RETOURNER_CORRECTION,
            self::REJETER_BUREAU,
            self::REJETER_DIVISION,
            self::REJETER_DIRECTION,
            self::REJETER,
            self::BLOQUER,
        ], true);
    }

    public function isHierarchicalValidation(): bool
    {
        return \in_array($this, [
            self::VALIDER_BUREAU,
            self::VALIDER_DIVISION,
            self::VALIDER_DIRECTION,
            self::VALIDER_INTERMEDIAIRE,
            self::VALIDER_FINAL,
            self::RETOURNER_BUREAU,
            self::RETOURNER_DIVISION,
            self::RETOURNER_DIRECTION,
            self::RETOURNER_CORRECTION,
            self::REJETER_BUREAU,
            self::REJETER_DIVISION,
            self::REJETER_DIRECTION,
            self::REJETER,
        ], true);
    }
}
