<?php

declare(strict_types=1);

namespace App\Tests\Unit\Security;

use App\Module\Document\Domain\Entity\Document;
use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\Role;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\DocumentVisibilityService;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\DocumentVoter;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

final class DocumentVisibilityServiceTest extends TestCase
{
    public function testAdminCannotViewBusinessDocument(): void
    {
        $service = $this->service();
        $admin = (new User())->addRoleEntity(new Role('ROLE_ADMIN', 'Admin'));
        $document = new Document();

        self::assertFalse($service->canViewDocument($admin, $document));
        self::assertSame('administrateur', $service->primaryDashboardRole($admin));
    }

    public function testSecretariatCannotViewConfidential(): void
    {
        $service = $this->service();
        $user = (new User())->addRoleEntity(new Role('ROLE_SECRETARIAT', 'Secrétariat'));
        $document = new Document();

        self::assertTrue($service->canViewDocument($user, $document));
        self::assertFalse($service->canViewConfidential($user, $document));
        self::assertFalse($service->canValidate($user, $document));
    }

    public function testChefBureauSeesOnlySameBureau(): void
    {
        $service = $this->service();
        $bureauA = new Bureau('APPLICATIONS', 'Bureau Applications');
        $bureauB = new Bureau('ARCHIVES', 'Bureau Archives');
        $this->setEntityId($bureauA, 1);
        $this->setEntityId($bureauB, 2);

        $chef = (new User())->addRoleEntity(new Role('ROLE_CHEF_BUREAU', 'Chef', 1))->setBureau($bureauA);
        $docSame = (new Document())->setBureauCourant($bureauA);
        $docOther = (new Document())->setBureauCourant($bureauB);

        self::assertTrue($service->canViewDocument($chef, $docSame));
        self::assertFalse($service->canViewDocument($chef, $docOther));
    }

    public function testDirectriceHasGlobalScope(): void
    {
        $service = $this->service();
        $user = (new User())->addRoleEntity(new Role('ROLE_DIRECTRICE', 'Directrice', 3));
        self::assertTrue($service->hasGlobalDocumentScope($user));

        $voter = new DocumentVoter($service, new RolePolicy());
        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        self::assertSame(
            VoterInterface::ACCESS_GRANTED,
            $voter->vote($token, new Document(), [DocumentVoter::VIEW]),
        );
    }

    private function service(): DocumentVisibilityService
    {
        $em = $this->createMock(EntityManagerInterface::class);

        return new DocumentVisibilityService(new RolePolicy(), $em);
    }

    private function setEntityId(object $entity, int $id): void
    {
        $ref = new \ReflectionProperty($entity, 'id');
        $ref->setAccessible(true);
        $ref->setValue($entity, $id);
    }
}
