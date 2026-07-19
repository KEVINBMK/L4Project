<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ReportPageTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testRapportsPageReturnsHtml(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/rapports');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'text/html; charset=UTF-8');
        self::assertSelectorExists('h1');
        self::assertSelectorExists('a[href*="/rapports/export"]');
        self::assertSelectorExists('a[href*="/rapports/apercu"]');
        self::assertSelectorNotExists('a[download]');
        self::assertNull($client->getResponse()->headers->get('content-disposition'));
    }

    public function testPreviewReturnsHtmlWithoutAttachment(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/rapports/apercu');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'text/html; charset=UTF-8');
        self::assertStringContainsString('Ministère du Plan', (string) $client->getResponse()->getContent());
        self::assertNull($client->getResponse()->headers->get('content-disposition'));
    }

    public function testCsvExportIsAttachmentAndSanitizedRoute(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/rapports/export/csv');

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('text/csv', (string) $client->getResponse()->headers->get('content-type'));
        self::assertStringContainsString('attachment; filename="rapport-systra-', (string) $client->getResponse()->headers->get('content-disposition'));
        self::assertStringStartsWith("\xEF\xBB\xBF", (string) $client->getResponse()->getContent());
    }

    public function testPdfExportReturnsDownloadableFile(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/rapports/export/pdf');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'application/pdf');
        self::assertStringContainsString(
            'attachment; filename="rapport-systra-',
            (string) $client->getResponse()->headers->get('content-disposition'),
        );
        self::assertStringStartsWith('%PDF', (string) $client->getResponse()->getContent());
    }

    public function testAdminGetsTechnicalReportOnly(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $crawler = $client->request('GET', '/rapports');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('technique', mb_strtolower($crawler->filter('h1')->text()));
    }
}
