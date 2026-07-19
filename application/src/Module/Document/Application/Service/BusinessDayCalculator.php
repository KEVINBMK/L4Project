<?php

declare(strict_types=1);

namespace App\Module\Document\Application\Service;

use DateInterval;
use DateTimeImmutable;

final class BusinessDayCalculator
{
    public function __construct(private readonly HolidayProviderInterface $holidayProvider)
    {
    }

    public function addBusinessDays(DateTimeImmutable $start, int $days): DateTimeImmutable
    {
        $date = $start;
        $remaining = max(0, $days);
        while ($remaining > 0) {
            $date = $date->add(new DateInterval('P1D'));
            $weekday = (int) $date->format('N');
            if ($weekday < 6 && !$this->holidayProvider->isHoliday($date)) {
                --$remaining;
            }
        }
        return $date;
    }
}
