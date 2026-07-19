<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum DeviationReason: string
{
    case DELEGATION = 'DELEGATION';
    case ABSENCE = 'ABSENCE';
    case APPUI = 'APPUI';
    case URGENCE = 'URGENCE';
    case REMPLACEMENT = 'REMPLACEMENT';

    public function label(): string
    {
        return match ($this) {
            self::DELEGATION => 'Délégation',
            self::ABSENCE => 'Absence',
            self::APPUI => 'Appui',
            self::URGENCE => 'Urgence',
            self::REMPLACEMENT => 'Remplacement',
        };
    }
}
