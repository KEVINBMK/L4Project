<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Module\Notification\Application\Service\NotificationService;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Notification\Infrastructure\Persistence\Doctrine\NotificationRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use App\Tests\Support\AuthenticatesUsers;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class NotificationConsultationTest extends WebTestCase
{
    use AuthenticatesUsers;

    public function testUnauthenticatedIsRedirectedToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/notifications');

        self::assertResponseRedirects();
        self::assertStringContainsString('/connexion', (string) $client->getResponse()->headers->get('Location'));
    }

    public function testUserSeesOnlyOwnNotificationsAndUnreadFirst(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);
        $repo = static::getContainer()->get(NotificationRepository::class);

        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        $secretaire = $users->findOneBy(['email' => 'secretaire@systra.local']);
        self::assertNotNull($agent);
        self::assertNotNull($secretaire);

        $this->purgeUserNotifications($em, (int) $agent->getId());
        $this->purgeUserNotifications($em, (int) $secretaire->getId());

        $suffix = uniqid('n', true);
        $ownUnread = $notifier->notify($agent, 'A-unread-'.$suffix, 'Message agent non lu', NotificationType::TACHE_AFFECTEE, null, null, '/taches');
        $ownRead = $notifier->notify($agent, 'A-read-'.$suffix, 'Message agent lu', NotificationType::INFO);
        $ownRead->marquerCommeLue();
        $foreign = $notifier->notify($secretaire, 'S-foreign-'.$suffix, 'Ne doit pas apparaître', NotificationType::ALERTE);
        $em->flush();

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/notifications');

        self::assertResponseIsSuccessful();
        $content = $crawler->text();
        self::assertStringContainsString('A-unread-'.$suffix, $content);
        self::assertStringContainsString('A-read-'.$suffix, $content);
        self::assertStringNotContainsString('S-foreign-'.$suffix, $content);

        $titles = $crawler->filter('.notification-list__title')->each(static fn ($node) => trim($node->text()));
        $unreadPos = array_search('A-unread-'.$suffix, $titles, true);
        $readPos = array_search('A-read-'.$suffix, $titles, true);
        self::assertNotFalse($unreadPos);
        self::assertNotFalse($readPos);
        self::assertLessThan($readPos, $unreadPos);

        self::assertSelectorExists('.notification-button__badge');
        self::assertSame('1', trim($crawler->filter('.notification-button__badge')->text()));
        self::assertSelectorExists('a[href="/taches"]');
        self::assertSame(1, $repo->countUnreadForUser($agent));

        foreach ([$ownUnread, $ownRead, $foreign] as $notification) {
            $entity = $em->find(\App\Module\Notification\Domain\Entity\Notification::class, $notification->getId());
            if ($entity) {
                $em->remove($entity);
            }
        }
        $em->flush();
    }

    public function testUnreadAndReadFilters(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);
        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        self::assertNotNull($agent);

        $this->purgeUserNotifications($em, (int) $agent->getId());

        $suffix = uniqid('f', true);
        $unread = $notifier->notify($agent, 'Filter-unread-'.$suffix, 'Non lue', NotificationType::INFO);
        $read = $notifier->notify($agent, 'Filter-read-'.$suffix, 'Lue', NotificationType::INFO);
        $read->marquerCommeLue();
        $em->flush();

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();

        $crawler = $client->request('GET', '/notifications?filtre=unread');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Filter-unread-'.$suffix, $crawler->text());
        self::assertStringNotContainsString('Filter-read-'.$suffix, $crawler->text());

        $crawler = $client->request('GET', '/notifications?filtre=read');
        self::assertResponseIsSuccessful();
        self::assertStringContainsString('Filter-read-'.$suffix, $crawler->text());
        self::assertStringNotContainsString('Filter-unread-'.$suffix, $crawler->text());

        foreach ([$unread, $read] as $notification) {
            $em->remove($em->find(\App\Module\Notification\Domain\Entity\Notification::class, $notification->getId()));
        }
        $em->flush();
    }

    public function testMarkOneAsReadIsIdempotentAndScoped(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);
        $repo = static::getContainer()->get(NotificationRepository::class);

        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        $secretaire = $users->findOneBy(['email' => 'secretaire@systra.local']);
        self::assertNotNull($agent);
        self::assertNotNull($secretaire);

        $this->purgeUserNotifications($em, (int) $agent->getId());
        $this->purgeUserNotifications($em, (int) $secretaire->getId());

        $suffix = uniqid('r', true);
        $own = $notifier->notify($agent, 'Read-me-'.$suffix, 'À lire', NotificationType::INFO);
        $foreign = $notifier->notify($secretaire, 'Foreign-'.$suffix, 'Étrangère', NotificationType::INFO);
        $em->flush();
        $ownPublicId = $own->getPublicId();
        $foreignPublicId = $foreign->getPublicId();
        $ownId = $own->getId();
        $foreignId = $foreign->getId();

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();

        $client->request('POST', '/notifications/'.$foreignPublicId.'/lire', [
            '_token' => 'dummy',
        ]);
        self::assertResponseStatusCodeSame(404);

        $crawler = $client->request('GET', '/notifications?filtre=unread');
        self::assertResponseIsSuccessful();
        $form = $crawler->filter('form[action*="'.$ownPublicId.'/lire"]')->form();
        $validToken = $form->get('_token')->getValue();

        $client->request('POST', '/notifications/'.$ownPublicId.'/lire', [
            '_token' => 'jeton-invalide',
        ]);
        self::assertResponseStatusCodeSame(403);

        $client->request('POST', '/notifications/'.$ownPublicId.'/lire', [
            '_token' => $validToken,
        ]);
        self::assertResponseRedirects();
        $client->followRedirect();

        $em->clear();
        $reloaded = $repo->findOneForUserByPublicId($agent, $ownPublicId);
        self::assertNotNull($reloaded);
        self::assertTrue($reloaded->estLue());
        self::assertNotNull($reloaded->getLueLe());
        $firstReadAt = $reloaded->getLueLe();

        $crawler = $client->request('GET', '/notifications?filtre=read');
        // Second marquage via service (idempotence métier) — le bouton disparaît une fois lue.
        $reloaded->marquerCommeLue();
        $em->flush();
        self::assertSame($firstReadAt?->format(DATE_ATOM), $reloaded->getLueLe()?->format(DATE_ATOM));

        $foreignReloaded = $repo->findOneForUserByPublicId($secretaire, $foreignPublicId);
        self::assertNotNull($foreignReloaded);
        self::assertFalse($foreignReloaded->estLue());

        foreach ([$ownId, $foreignId] as $id) {
            $entity = $em->find(\App\Module\Notification\Domain\Entity\Notification::class, $id);
            if ($entity) {
                $em->remove($entity);
            }
        }
        $em->flush();
    }

    public function testMarkAllReadOnlyAffectsCurrentUser(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);
        $repo = static::getContainer()->get(NotificationRepository::class);

        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        $secretaire = $users->findOneBy(['email' => 'secretaire@systra.local']);
        self::assertNotNull($agent);
        self::assertNotNull($secretaire);

        $this->purgeUserNotifications($em, (int) $agent->getId());
        $this->purgeUserNotifications($em, (int) $secretaire->getId());

        $suffix = uniqid('a', true);
        $agentNotif = $notifier->notify($agent, 'All-agent-'.$suffix, 'Agent', NotificationType::INFO);
        $secretNotif = $notifier->notify($secretaire, 'All-secret-'.$suffix, 'Secrétariat', NotificationType::INFO);
        $em->flush();
        $agentId = $agentNotif->getId();
        $secretId = $secretNotif->getId();

        $beforeSecret = $repo->countUnreadForUser($secretaire);

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/notifications');
        $form = $crawler->selectButton('Tout marquer comme lu')->form();
        $client->submit($form);
        self::assertResponseRedirects('/notifications');

        $em->clear();
        self::assertSame(0, $repo->countUnreadForUser($agent));
        self::assertSame($beforeSecret, $repo->countUnreadForUser($secretaire));

        foreach ([$agentId, $secretId] as $id) {
            $entity = $em->find(\App\Module\Notification\Domain\Entity\Notification::class, $id);
            if ($entity) {
                $em->remove($entity);
            }
        }
        $em->flush();
    }

    public function testPaginationKeepsFilter(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);
        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        self::assertNotNull($agent);

        $this->purgeUserNotifications($em, (int) $agent->getId());

        $suffix = uniqid('p', true);
        $created = [];
        for ($i = 0; $i < 11; ++$i) {
            $created[] = $notifier->notify($agent, sprintf('Page-%s-%02d', $suffix, $i), 'Pagination', NotificationType::INFO);
        }
        $em->flush();
        $createdIds = array_map(static fn ($n) => $n->getId(), $created);

        $this->loginAs($client, 'agent@systra.local');
        $client->followRedirect();
        $crawler = $client->request('GET', '/notifications?filtre=unread&page=2');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('.pagination');
        self::assertSelectorExists('a.page-link[href*="filtre=unread"]');

        foreach ($createdIds as $id) {
            $entity = $em->find(\App\Module\Notification\Domain\Entity\Notification::class, $id);
            if ($entity) {
                $em->remove($entity);
            }
        }
        $em->flush();
    }

    public function testAdminDoesNotSeeOtherUsersNotifications(): void
    {
        $client = static::createClient();
        $em = static::getContainer()->get(EntityManagerInterface::class);
        $users = static::getContainer()->get(UserRepository::class);
        $notifier = static::getContainer()->get(NotificationService::class);

        $agent = $users->findOneBy(['email' => 'agent@systra.local']);
        $admin = $users->findOneBy(['email' => 'admin@systra.local']);
        self::assertNotNull($agent);
        self::assertNotNull($admin);

        $this->purgeUserNotifications($em, (int) $agent->getId());
        $this->purgeUserNotifications($em, (int) $admin->getId());

        $suffix = uniqid('adm', true);
        $agentNotif = $notifier->notify($agent, 'Admin-should-not-see-'.$suffix, 'Métier', NotificationType::DOSSIER_BLOQUE);
        $adminNotif = $notifier->notify($admin, 'Admin-own-'.$suffix, 'Technique', NotificationType::INFO);
        $em->flush();

        $this->loginAs($client, 'admin@systra.local', 'Admin123!');
        $client->followRedirect();
        $crawler = $client->request('GET', '/notifications');
        self::assertResponseIsSuccessful();
        $text = $crawler->text();
        self::assertStringNotContainsString('Admin-should-not-see-'.$suffix, $text);
        self::assertStringContainsString('Admin-own-'.$suffix, $text);

        foreach ([$agentNotif->getId(), $adminNotif->getId()] as $id) {
            $entity = $em->find(\App\Module\Notification\Domain\Entity\Notification::class, $id);
            if ($entity) {
                $em->remove($entity);
            }
        }
        $em->flush();
    }

    private function purgeUserNotifications(EntityManagerInterface $em, int $userId): void
    {
        $em->createQuery('DELETE FROM App\Module\Notification\Domain\Entity\Notification n WHERE IDENTITY(n.destinataire) = :uid')
            ->setParameter('uid', $userId)
            ->execute();
    }
}
