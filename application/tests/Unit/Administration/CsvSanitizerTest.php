<?php

declare(strict_types=1);

namespace App\Tests\Unit\Administration;

use App\Module\Administration\Infrastructure\Export\CsvSanitizer;
use PHPUnit\Framework\TestCase;

final class CsvSanitizerTest extends TestCase
{
    public function testDangerousPrefixesAreNeutralized(): void
    {
        self::assertSame("'=1+1", CsvSanitizer::cell('=1+1'));
        self::assertSame("'+cmd", CsvSanitizer::cell('+cmd'));
        self::assertSame("'-2", CsvSanitizer::cell('-2'));
        self::assertSame("'@SUM", CsvSanitizer::cell('@SUM'));
    }

    public function testSafeValuesRemainUnchanged(): void
    {
        self::assertSame('DANTIC/2026/0001', CsvSanitizer::cell('DANTIC/2026/0001'));
        self::assertSame('', CsvSanitizer::cell(null));
        self::assertSame(['OK', "'=hack"], CsvSanitizer::row(['OK', '=hack']));
    }
}
