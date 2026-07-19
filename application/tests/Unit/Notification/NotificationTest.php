<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Tache\Domain\Entity\Tache;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class NotificationTest extends TestCase
{
    public function testCreateWithDestinataireIsUnread(): void
    {
        $user = $this->createUser();
        $notification = Notification::create(
            $user,
            NotificationType::TACHE_AFFECTEE,
            'Tâche affectée',
            'Une nouvelle tâche vous a été affectée.',
        );

        self::assertSame($user, $notification->getDestinataire());
        self::assertFalse($notification->estLue());
        self::assertNull($notification->getDateLecture());
        self::assertInstanceOf(DateTimeImmutable::class, $notification->getDateCreation());
        self::assertSame(NotificationType::TACHE_AFFECTEE, $notification->getType());
        self::assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', $notification->getPublicId());
    }

    public function testTypeTitreAndMessageAreMandatory(): void
    {
        $user = $this->createUser();

        $this->expectException(BusinessRuleViolation::class);
        Notification::create($user, NotificationType::INFO, '   ', 'Message valide');
    }

    public function testEmptyMessageIsRejected(): void
    {
        $user = $this->createUser();

        $this->expectException(BusinessRuleViolation::class);
        Notification::create($user, NotificationType::INFO, 'Titre valide', "  \n");
    }

    public function testHtmlIsStrippedFromTitreAndMessage(): void
    {
        $notification = Notification::create(
            $this->createUser(),
            NotificationType::INFO,
            '<b>Titre</b>',
            '<em>Message</em> propre',
        );

        self::assertSame('Titre', $notification->getTitre());
        self::assertSame('Message propre', $notification->getMessage());
        self::assertStringNotContainsString('<', $notification->getTitre());
        self::assertStringNotContainsString('<', $notification->getMessage());
    }

    public function testMarkAsReadIsIdempotent(): void
    {
        $notification = Notification::create(
            $this->createUser(),
            NotificationType::DOSSIER_BLOQUE,
            'Dossier bloqué',
            'Le dossier a été bloqué.',
        );

        $notification->marquerCommeLue();
        $firstReadAt = $notification->getLueLe();
        self::assertTrue($notification->estLue());
        self::assertInstanceOf(DateTimeImmutable::class, $firstReadAt);

        usleep(1000);
        $notification->marquerCommeLue();
        self::assertSame($firstReadAt, $notification->getLueLe());
    }

    public function testAssociateDocumentAndResolveInternalLink(): void
    {
        $document = $this->createConfiguredMock(Document::class, [
            'getPublicId' => '01HDOCUMENTPUBLICIDTEST01',
        ]);

        $notification = Notification::create(
            $this->createUser(),
            NotificationType::DOSSIER_VALIDE,
            'Dossier validé',
            'Le dossier a été validé.',
            $document,
        );

        self::assertSame($document, $notification->getDocument());
        self::assertSame('/documents/01HDOCUMENTPUBLICIDTEST01', $notification->obtenirLienInterne());
    }

    public function testAssociateTacheAndResolveInternalLink(): void
    {
        $tache = $this->createConfiguredMock(Tache::class, [
            'getPublicId' => '01HTACHEPUBLICIDTEST00001',
        ]);

        $notification = Notification::create(
            $this->createUser(),
            NotificationType::TACHE_TRANSMISE,
            'Tâche transmise',
            'La tâche a été transmise.',
            null,
            $tache,
        );

        self::assertSame($tache, $notification->getTache());
        self::assertSame('/taches/01HTACHEPUBLICIDTEST00001', $notification->obtenirLienInterne());
    }

    public function testExplicitInternalLinkTakesPrecedence(): void
    {
        $document = $this->createConfiguredMock(Document::class, [
            'getPublicId' => '01HDOCUMENTPUBLICIDTEST02',
        ]);

        $notification = Notification::create(
            $this->createUser(),
            NotificationType::VALIDATION_BUREAU_REQUISE,
            'Validation requise',
            'Merci de valider le dossier.',
            $document,
            null,
            '/validations',
        );

        self::assertSame('/validations', $notification->obtenirLienInterne());
    }

    public function testExternalLinkIsRejected(): void
    {
        $this->expectException(BusinessRuleViolation::class);
        Notification::create(
            $this->createUser(),
            NotificationType::INFO,
            'Titre',
            'Message',
            null,
            null,
            'https://exemple.externe/phishing',
        );
    }

    public function testDestinataireCannotBeReassigned(): void
    {
        $notification = Notification::create(
            $this->createUser('agent@systra.local'),
            NotificationType::INFO,
            'Titre',
            'Message',
        );

        $this->expectException(BusinessRuleViolation::class);
        $notification->setDestinataire($this->createUser('autre@systra.local'));
    }

    public function testLegacyPhase3TypesRemainCompatible(): void
    {
        self::assertSame(NotificationType::INFO, NotificationType::fromCode('INFO'));
        self::assertSame(NotificationType::ALERTE, NotificationType::fromCode('alerte'));
        self::assertTrue(NotificationType::ALERTE->estUrgente());
        self::assertSame('generique', NotificationType::INFO->categorie());
        self::assertSame('dossier', NotificationType::DOSSIER_BLOQUE->categorie());

        $notification = (new Notification())
            ->setDestinataire($this->createUser())
            ->setTitre('Compat Phase 3')
            ->setMessage('Ancien type ALERTE')
            ->setType('ALERTE');

        self::assertSame(NotificationType::ALERTE, $notification->getType());
        self::assertFalse($notification->estLue());
    }

    public function testUnknownTypeIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        NotificationType::fromCode('INCONNU');
    }

    private function createUser(string $email = 'destinataire@systra.local'): User
    {
        return $this->createConfiguredMock(User::class, [
            'getEmail' => $email,
        ]);
    }
}
