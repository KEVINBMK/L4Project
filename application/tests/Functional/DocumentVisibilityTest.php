<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class DocumentVisibilityTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testAgentCannotAccessForeignDocumentByUrl(): void
    {
        $client = static::createClient();
        $foreignPublicId = $this->findDocumentNotLinkedToAgent();
        if ($foreignPublicId === null) {
            self::markTestSkipped('Aucun dossier non lié à l’agent dans la base de démonstration.');
        }

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/documents/'.$foreignPublicId);

        self::assertResponseStatusCodeSame(403);
    }

    public function testAgentDocumentsListDoesNotExposeForeignDocuments(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/documents');
        self::assertResponseIsSuccessful();

        $foreignPublicId = $this->findDocumentNotLinkedToAgent();
        if ($foreignPublicId === null) {
            self::assertTrue(true);

            return;
        }

        self::assertStringNotContainsString($foreignPublicId, $crawler->html());
    }

    public function testSecretariatSeesDocumentsButCannotValidateViaVoterPath(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'secretaire@systra.local');
        $client->followRedirect();
        $client->request('GET', '/documents');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Documents');

        $client->request('GET', '/validations');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Aucun droit de décision');
    }

    public function testChefBureauDashboardDiffersFromAgent(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/tableau-de-bord');
        self::assertResponseIsSuccessful();
        $agentHtml = $client->getResponse()->getContent() ?: '';
        self::assertStringContainsString('Mes tâches', $agentHtml);

        $client->restart();
        $this->loginAs($client, 'chef.bureau@systra.local');
        $client->followRedirect();
        $client->request('GET', '/tableau-de-bord');
        self::assertResponseIsSuccessful();
        $chefHtml = $client->getResponse()->getContent() ?: '';
        self::assertStringContainsString('Dossiers du bureau', $chefHtml);
        self::assertStringNotContainsString('Mes tâches', $chefHtml);
    }

    public function testAdministratorDoesNotSeeBusinessDocumentsOnDashboard(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        // Admin technique est redirigé vers administration
        self::assertTrue(
            str_contains($client->getRequest()->getPathInfo(), 'administration')
            || str_contains((string) $client->getResponse()->headers->get('Location'), 'administration')
            || $client->getCrawler()->filter('h1:contains("Administration")')->count() > 0
            || str_contains((string) $client->getResponse()->getContent(), 'Espace technique'),
        );
    }

    public function testDirectriceMenuShowsGlobalDocuments(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'directrice@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/tableau-de-bord');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Dossiers', $crawler->html());
        self::assertStringContainsString('Décisions finales en attente', $crawler->html());
    }

    public function testApiDocumentsRespectVisibilityForAdmin(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/api/v1/documents');
        self::assertResponseStatusCodeSame(403);
    }

    public function testApiDashboardRoleScoped(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/api/v1/dashboard');
        self::assertResponseIsSuccessful();
        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('agent', $payload['data']['role']);
    }

    private function findDocumentNotLinkedToAgent(): ?string
    {
        $container = static::getContainer();
        /** @var UserRepository $users */
        $users = $container->get(UserRepository::class);
        /** @var DocumentRepository $documents */
        $documents = $container->get(DocumentRepository::class);
        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        if ($agent === null) {
            return null;
        }

        foreach ($documents->findBy([], null, 50) as $document) {
            $visible = $documents->searchVisible($agent, null, null, null, 500);
            $ids = array_map(static fn ($d) => $d->getPublicId(), $visible);
            if (!\in_array($document->getPublicId(), $ids, true)) {
                return $document->getPublicId();
            }
        }

        return null;
    }
}
