<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum EventType: string
{
    case RECEPTION = 'RECEPTION';
    case MISE_EN_ACTION = 'MISE_EN_ACTION';
    case AFFECTATION = 'AFFECTATION';
    case TRAITEMENT = 'TRAITEMENT';
    case TRANSMISSION = 'TRANSMISSION';
    case VALIDATION = 'VALIDATION';
    case REJET = 'REJET';
    case BLOCAGE = 'BLOCAGE';
    case CLOTURE = 'CLOTURE';
    case REPRISE = 'REPRISE';
    case ARCHIVAGE = 'ARCHIVAGE';
}
