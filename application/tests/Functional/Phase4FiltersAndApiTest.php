<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class Phase4FiltersAndApiTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testDocumentFiltersPageLoads(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/documents?filtre=actifs');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form[method="get"]');
        self::assertSelectorExists('select[name="filtre"]');
    }

    public function testTaskFiltersAndOverdue(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/taches?filtre=en_retard');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form[method="get"]');
    }

    public function testApiNotificationsRequireAuth(): void
    {
        $client = static::createClient();
        $client->request('GET', '/api/v1/notifications');
        self::assertTrue(\in_array($client->getResponse()->getStatusCode(), [401, 302], true));
    }

    public function testApiNotificationsAndIndicatorsForAgent(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();

        $client->request('GET', '/api/v1/notifications/non-lues/count');
        self::assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertIsArray($payload);
        self::assertArrayHasKey('data', $payload);
        self::assertArrayHasKey('count', $payload['data']);

        $client->request('GET', '/api/v1/indicateurs/dashboard');
        self::assertResponseIsSuccessful();
        $indicators = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertSame('agent', $indicators['data']['role'] ?? null);
        self::assertArrayHasKey('documents', $indicators['data']);

        $client->request('GET', '/api/v1/rapports/synthese');
        self::assertResponseIsSuccessful();
    }

    public function testApiAdminIndicatorsAreTechnical(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/api/v1/indicateurs/dashboard');
        self::assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true);
        self::assertSame('administrateur', $payload['data']['role'] ?? null);
        self::assertArrayHasKey('documents', $payload['data']);
        self::assertNull($payload['data']['documents']);
        self::assertArrayHasKey('technique', $payload['data']);
    }
}
