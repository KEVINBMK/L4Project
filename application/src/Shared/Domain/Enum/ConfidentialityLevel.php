<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum ConfidentialityLevel: string
{
    case PUBLIC = 'PUBLIC';
    case INTERNE = 'INTERNE';
    case RESTREINT = 'RESTREINT';
    case CONFIDENTIEL = 'CONFIDENTIEL';

    public function label(): string
    {
        return match ($this) {
            self::PUBLIC => 'Public',
            self::INTERNE => 'Interne',
            self::RESTREINT => 'Restreint',
            self::CONFIDENTIEL => 'Confidentiel',
        };
    }
}
