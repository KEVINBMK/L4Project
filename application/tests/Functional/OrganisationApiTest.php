<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class OrganisationApiTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testMeEndpointIsProtected(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/me');

        self::assertResponseStatusCodeSame(401);
        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('AUTHENTICATION_REQUIRED', $payload['error']['code']);
    }

    public function testMeEndpointReturnsDtoWithoutSensitiveFields(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/api/v1/me');

        self::assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('data', $payload);
        self::assertSame('agent@systra.local', $payload['data']['email']);
        self::assertArrayNotHasKey('password', $payload['data']);
        self::assertArrayNotHasKey('passwordHash', $payload['data']);
        $raw = (string) $client->getResponse()->getContent();
        self::assertStringNotContainsString('password', strtolower($raw));
        self::assertStringNotContainsString('$2', $raw);
    }

    public function testUtilisateursApiIsAdminOnly(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/api/v1/utilisateurs');
        self::assertResponseStatusCodeSame(403);

        $client->restart();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/api/v1/utilisateurs');
        self::assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('data', $payload);
        $raw = (string) $client->getResponse()->getContent();
        self::assertStringNotContainsString('"password"', $raw);
    }

    public function testBureauxApiRequiresAuthentication(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/bureaux');
        self::assertResponseStatusCodeSame(401);
    }
}
