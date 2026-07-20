<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatesUsers;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class Phase51UxSimplificationTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testAgentNavigationHasAtMostFivePrimaryDestinations(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $crawler = $client->followRedirect();
        self::assertResponseIsSuccessful();

        $primaryLinks = $crawler->filter('.institutional-header__nav .institutional-nav__link')->each(
            static fn ($node) => trim($node->text()),
        );
        // "Plus" is a button counted in links via dropdown-toggle class institutional-nav__link
        self::assertLessThanOrEqual(5, count($primaryLinks));
        self::assertNotContains('Mot de passe', $primaryLinks);
        self::assertSelectorExists('#userMenuButton');
        self::assertSelectorExists('.notification-button');
        self::assertSelectorExists('.connected-footer');
        self::assertSelectorNotExists('.institutional-footer__content');
    }

    public function testAgentDashboardShowsAtMostThreeMetrics(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $crawler = $client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('.next-step-panel, .card .btn-primary, a.btn-primary');
        self::assertLessThanOrEqual(3, $crawler->filter('.compact-metric')->count());
    }

    public function testDocumentFiltersAdvancedAreCollapsed(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/documents');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('#documentAdvancedFilters');
        self::assertSelectorExists('[data-bs-target="#documentAdvancedFilters"]');
        self::assertStringNotContainsString('name="publicId"', $crawler->html());
    }

    public function testDocumentShowUsesBackendPreparedActions(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'secretaire@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/documents');
        self::assertResponseIsSuccessful();
        $link = $crawler->filter('table a, .table a')->first();
        if ($link->count() === 0) {
            self::markTestSkipped('Aucun document visible pour le secrétariat dans l’environnement de test.');
        }
        $client->click($link->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('#next-step-title');
        self::assertSelectorExists('.progress-steps');
        $html = $client->getResponse()->getContent() ?? '';
        self::assertStringNotContainsString('can_validate', $html);
        self::assertStringNotContainsString('next_validation_level', $html);
    }

    public function testTemplatesContainNoEmDash(): void
    {
        $root = dirname(__DIR__, 2).'/templates';
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root));
        $hits = [];
        foreach ($iterator as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'twig') {
                continue;
            }
            $content = file_get_contents($file->getPathname());
            if ($content !== false && str_contains($content, '—')) {
                $hits[] = $file->getPathname();
            }
        }
        self::assertSame([], $hits, 'Aucun trait long — ne doit rester dans les templates.');
    }

    public function testLogoutStillAvailableInUserMenu(): void
    {
        $client = static::createClient();
        $this->loginAs($client, 'agent@systra.local');
        $crawler = $client->followRedirect();
        self::assertSelectorExists('form[action="/deconnexion"]');
        self::assertGreaterThan(0, $crawler->filter('#userMenuButton')->count());
    }
}
