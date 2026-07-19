<?php

declare(strict_types=1);

namespace App\Tests\Unit\Document;

use App\Module\Document\Application\Service\ReferenceGenerator;
use DateTimeImmutable;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\TestCase;

final class ReferenceGeneratorTest extends TestCase
{
    public function testReferenceUsesYearAndSequenceFormat(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->expects(self::once())
            ->method('transactional')
            ->willReturnCallback(static function (callable $callback) use ($connection): string {
                return $callback($connection);
            });
        $connection->expects(self::once())
            ->method('fetchAssociative')
            ->willReturn(false);
        $connection->expects(self::once())
            ->method('insert')
            ->with('document_reference_counters', ['annee' => 2026, 'dernier_numero' => 1]);

        $reference = (new ReferenceGenerator($connection))->generate(new DateTimeImmutable('2026-07-19 10:00:00'));
        self::assertSame('DANTIC/2026/0001', $reference);
    }

    public function testReferenceIncrementsExistingCounter(): void
    {
        $connection = $this->createMock(Connection::class);
        $connection->method('transactional')->willReturnCallback(static function (callable $callback) use ($connection): string {
            return $callback($connection);
        });
        $connection->method('fetchAssociative')->willReturn(['annee' => 2026, 'dernier_numero' => 12]);
        $connection->expects(self::once())
            ->method('update')
            ->with('document_reference_counters', ['dernier_numero' => 13], ['annee' => 2026]);

        $reference = (new ReferenceGenerator($connection))->generate(new DateTimeImmutable('2026-03-01'));
        self::assertSame('DANTIC/2026/0013', $reference);
    }
}
