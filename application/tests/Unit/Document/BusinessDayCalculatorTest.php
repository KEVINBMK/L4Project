<?php

declare(strict_types=1);

namespace App\Tests\Unit\Document;

use App\Module\Document\Application\Service\BusinessDayCalculator;
use App\Module\Document\Application\Service\HolidayProviderInterface;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class BusinessDayCalculatorTest extends TestCase
{
    public function testWeekendAndHolidayAreSkipped(): void
    {
        $holidayProvider = new class implements HolidayProviderInterface {
            public function isHoliday(DateTimeImmutable $date): bool
            {
                return $date->format('Y-m-d') === '2026-07-20';
            }
        };

        $result = (new BusinessDayCalculator($holidayProvider))->addBusinessDays(new DateTimeImmutable('2026-07-17'), 2);
        self::assertSame('2026-07-22', $result->format('Y-m-d'));
    }
}
