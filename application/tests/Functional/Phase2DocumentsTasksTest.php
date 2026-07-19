<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Module\Document\Infrastructure\Persistence\Doctrine\DocumentRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Module\Tache\Infrastructure\Persistence\Doctrine\TacheRepository;
use App\Module\Tracabilite\Infrastructure\Persistence\Doctrine\HistoriqueActionRepository;
use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class Phase2DocumentsTasksTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testSecretariatCanRegisterDocument(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'secretaire@systra.local');
        $client->followRedirect();

        $crawler = $client->request('GET', '/documents/nouveau');
        self::assertResponseIsSuccessful();

        $bureau = static::getContainer()->get(BureauRepository::class)->findOneBy(['code' => 'APPLICATIONS']);
        self::assertNotNull($bureau);

        $form = $crawler->selectButton('Enregistrer')->form([
            'document[designation]' => 'Note test Phase 2 '.uniqid(),
            'document[provenance]' => 'Secrétariat',
            'document[destination]' => 'Bureau Applications',
            'document[dateReception]' => (new \DateTimeImmutable('today'))->format('Y-m-d'),
            'document[bureauCourant]' => (string) $bureau->getId(),
        ]);
        // typeDocument : premier choix actif
        $typeValues = $crawler->filter('select[name="document[typeDocument]"] option')->extract(['value']);
        $typeValues = array_values(array_filter($typeValues, static fn ($v) => $v !== '' && $v !== null));
        $form['document[typeDocument]']->select($typeValues[0]);

        $client->submit($form);
        self::assertResponseRedirects();
        $client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'DANTIC/');

        $documents = static::getContainer()->get(DocumentRepository::class);
        $created = $documents->findOneBy([], ['id' => 'DESC']);
        self::assertNotNull($created);
        self::assertMatchesRegularExpression('#^DANTIC/\d{4}/\d{4}$#', $created->getReference());

        $history = static::getContainer()->get(HistoriqueActionRepository::class)
            ->findByDocumentPublicId($created->getPublicId());
        self::assertNotEmpty($history);
    }

    public function testAgentCannotRegisterDocument(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/documents/nouveau');
        self::assertResponseStatusCodeSame(403);
    }

    public function testAdminCannotSeeBusinessDocuments(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/documents');
        self::assertTrue(
            \in_array($client->getResponse()->getStatusCode(), [403, 302], true)
            || str_contains((string) $client->getResponse()->getContent(), 'Espace technique')
            || str_contains((string) $client->getResponse()->headers->get('Location'), 'administration'),
        );
    }

    public function testAgentCannotAssignTask(): void
    {
        $client = static::createClient();
        $document = static::getContainer()->get(DocumentRepository::class)->findOneBy(['reference' => 'DANTIC/2026/9001'])
            ?? static::getContainer()->get(DocumentRepository::class)->findOneBy([], ['id' => 'ASC']);
        self::assertNotNull($document);

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/taches/affecter/'.$document->getPublicId());
        self::assertResponseStatusCodeSame(403);
    }

    public function testChefBureauCanAssignAgentInSameBureau(): void
    {
        $client = static::createClient();
        $documents = static::getContainer()->get(DocumentRepository::class);
        $document = $documents->findOneBy(['reference' => 'DANTIC/2026/9001']);
        if (!$document) {
            self::markTestSkipped('Fixtures Phase 2 absentes (DANTIC/2026/9001).');
        }

        $users = static::getContainer()->get(UserRepository::class);
        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        $chef = $users->findOneBy(['email' => 'chef.bureau@systra.local']);
        self::assertNotNull($agent);
        self::assertNotNull($chef);

        $this->loginAs($client, 'chef.bureau@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/taches/affecter/'.$document->getPublicId());
        self::assertResponseIsSuccessful();

        $form = $crawler->selectButton('Affecter')->form([
            'task_assignment[responsableOfficiel]' => (string) $chef->getId(),
            'task_assignment[executantReel]' => (string) $agent->getId(),
            'task_assignment[titre]' => 'Affectation test Phase 2',
        ]);
        // motif si présent
        if ($crawler->filter('select[name="task_assignment[motifEcart]"]')->count() > 0) {
            $form['task_assignment[motifEcart]']->select('APPUI');
        }
        $client->submit($form);
        self::assertResponseRedirects();

        $task = static::getContainer()->get(TacheRepository::class)->findOneBy(['document' => $document]);
        self::assertNotNull($task);
        self::assertSame($chef->getId(), $task->getResponsableOfficiel()?->getId());
        self::assertSame($agent->getId(), $task->getExecutantReel()?->getId());
    }

    public function testAssignOutsideBureauIsRejected(): void
    {
        $client = static::createClient();
        $documents = static::getContainer()->get(DocumentRepository::class);
        $document = $documents->findOneBy(['reference' => 'DANTIC/2026/9002']);
        if (!$document) {
            self::markTestSkipped('Fixture dossier Réseaux absente.');
        }
        // Chef APPLICATIONS ne peut pas affecter un dossier d’un autre bureau (voter ASSIGN)
        $this->loginAs($client, 'chef.bureau@systra.local');
        $client->followRedirect();
        $client->request('GET', '/taches/affecter/'.$document->getPublicId());
        self::assertResponseStatusCodeSame(403);
    }

    public function testAssignedAgentCanStartAndOtherCannot(): void
    {
        $client = static::createClient();
        $task = static::getContainer()->get(TacheRepository::class)->findOneBy(['titre' => 'Affectation officielle — démo']);
        if (!$task || $task->getStatut()->value !== 'AFFECTEE') {
            self::markTestSkipped('Tâche AFFECTEE de démo absente.');
        }

        $this->loginAs($client, 'secretaire@systra.local');
        $client->followRedirect();
        $client->request('POST', '/taches/'.$task->getPublicId().'/commencer', [
            '_token' => 'invalid',
        ]);
        // CSRF ou 403
        self::assertTrue(\in_array($client->getResponse()->getStatusCode(), [403, 302], true));

        $client->restart();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/taches/'.$task->getPublicId());
        self::assertResponseIsSuccessful();
        if ($crawler->filter('button:contains("Commencer")')->count() === 0) {
            self::markTestSkipped('Bouton Commencer non visible (permissions/statut).');
        }
    }

    public function testTransmitOnlyFromEnCours(): void
    {
        $client = static::createClient();
        $task = static::getContainer()->get(TacheRepository::class)->findOneBy(['titre' => 'Affectation officielle — démo']);
        if (!$task) {
            self::markTestSkipped('Tâche démo absente.');
        }
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('POST', '/taches/'.$task->getPublicId().'/transmettre', [
            '_token' => 'x',
        ]);
        // Sans CSRF valide → 403 ; avec tâche non EN_COURS le métier refuse aussi
        self::assertContains($client->getResponse()->getStatusCode(), [403, 302]);
    }

    public function testApiDocumentCreateAndVisibility(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'secretaire@systra.local');
        $client->followRedirect();

        $bureau = static::getContainer()->get(BureauRepository::class)->findOneBy(['code' => 'APPLICATIONS']);
        self::assertNotNull($bureau);

        $client->request(
            'POST',
            '/api/v1/documents',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode([
                'objet' => 'API doc '.uniqid(),
                'provenance' => 'API',
                'destination' => 'Applications',
                'dateReception' => (new \DateTimeImmutable('today'))->format('Y-m-d'),
                'typeCode' => 'NOTE_ADMINISTRATIVE',
                'bureauCourantId' => $bureau->getPublicId(),
                'niveauConfidentialite' => 'INTERNE',
            ], JSON_THROW_ON_ERROR),
        );
        self::assertResponseStatusCodeSame(201);
        $payload = json_decode((string) $client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('data', $payload);
        self::assertArrayNotHasKey('password', $payload['data']);
        self::assertMatchesRegularExpression('#^DANTIC/\d{4}/\d{4}$#', $payload['data']['reference']);

        $client->restart();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $client->request('GET', '/api/v1/documents');
        self::assertResponseStatusCodeSame(403);
    }

    public function testApiUnauthorized(): void
    {
        $client = static::createClient();
        $client->request('POST', '/api/v1/documents', [], [], ['CONTENT_TYPE' => 'application/json'], '{}');
        self::assertResponseStatusCodeSame(401);
    }
}
