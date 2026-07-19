<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use DateTimeImmutable;

interface HolidayProviderInterface
{
    public function isHoliday(DateTimeImmutable $date): bool;
}
