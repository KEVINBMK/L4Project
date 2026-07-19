<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

#[Group('database')]
final class DatabaseConnectionTest extends KernelTestCase
{
    public function testSymfonyConnectsToMySql(): void
    {
        if (getenv('RUN_DB_TESTS') !== '1') {
            self::markTestSkipped('Définir RUN_DB_TESTS=1 dans l’environnement Docker pour exécuter ce contrôle.');
        }

        self::bootKernel();
        $connection = self::getContainer()->get(Connection::class);
        self::assertSame('systra', $connection->fetchOne('SELECT DATABASE()'));
        self::assertSame('InnoDB', $connection->fetchOne(
            "SELECT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'documents'"
        ));
    }
}
