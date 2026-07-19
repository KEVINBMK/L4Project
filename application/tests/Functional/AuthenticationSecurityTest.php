<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AuthenticationSecurityTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testSuccessfulLoginRedirectsToDashboard(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');

        self::assertResponseRedirects('/tableau-de-bord');
        $client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('body');
    }

    public function testLoginRejectedWithWrongPassword(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local', 'WrongPassword!');

        self::assertResponseStatusCodeSame(302);
        $client->followRedirect();
        self::assertSelectorExists('.alert-danger');
    }

    public function testDisabledUserCannotLogin(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'systeme@systra.local', 'Systra123!');

        self::assertResponseStatusCodeSame(302);
        $client->followRedirect();
        self::assertSelectorExists('.alert-danger');
        self::assertSelectorTextNotContains('.alert-danger', 'désactivé');
    }

    public function testLoginFormRequiresCsrfToken(): void
    {
        $client = static::createClient();
        $client->request('GET', '/connexion');
        self::assertSelectorExists('input[name="_csrf_token"]');

        $client->request('POST', '/connexion', [
            '_username' => 'agent@systra.local',
            '_password' => 'Systra123!',
            '_csrf_token' => 'invalid-token',
        ]);
        self::assertResponseStatusCodeSame(302);
        $client->followRedirect();
        self::assertSelectorExists('.alert-danger');
    }
}
