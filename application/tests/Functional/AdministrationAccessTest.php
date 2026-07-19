<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdministrationAccessTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testAgentIsDeniedAdministration(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/administration/utilisateurs');

        self::assertResponseStatusCodeSame(403);
    }

    public function testAdministratorCanAccessAdministration(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/administration/utilisateurs');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Utilisateurs');
    }

    public function testAdministratorCanAccessRolesPage(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/administration/roles');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('code', 'ROLE_ADMIN');
    }
}
