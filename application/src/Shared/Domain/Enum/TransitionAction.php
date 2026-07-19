<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum TransitionAction: string
{
    case METTRE_EN_ACTION = 'mettre_en_action';
    case AFFECTER = 'affecter';
    case DEMARRER_TRAITEMENT = 'demarrer_traitement';
    case TRANSMETTRE = 'transmettre';
    case DEMANDER_VALIDATION = 'demander_validation';
    case VALIDER_INTERMEDIAIRE = 'valider_intermediaire';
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
}
