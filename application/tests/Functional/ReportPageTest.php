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
        self::assertSelectorTextContains('h1', 'Rapports');
        self::assertSelectorExists('a[href*="/rapports/export.pdf"]');
        self::assertSelectorExists('a[href*="/rapports/export.csv"]');
        self::assertSelectorNotExists('a[download]');
    }

    public function testPdfExportReturnsDownloadableFile(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $client->request('GET', '/rapports/export.pdf');

        self::assertResponseIsSuccessful();
        self::assertResponseHeaderSame('content-type', 'application/pdf');
        self::assertStringContainsString(
            'attachment; filename="systra-rapports.pdf"',
            (string) $client->getResponse()->headers->get('content-disposition'),
        );
        self::assertStringStartsWith('%PDF', (string) $client->getResponse()->getContent());
    }
}
