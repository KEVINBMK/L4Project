<?php

declare(strict_types=1);

namespace App\Shared\Domain\Enum;

enum ValidationDecision: string
{
    case VALIDEE = 'VALIDEE';
    case RETOURNEE = 'RETOURNEE';
    case REJETEE = 'REJETEE';
}
