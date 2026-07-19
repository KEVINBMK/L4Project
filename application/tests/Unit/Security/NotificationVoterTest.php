<?php

declare(strict_types=1);

namespace App\Tests\Unit\Security;

use App\Module\Notification\Domain\Entity\Notification;
use App\Module\Notification\Domain\Enum\NotificationType;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Infrastructure\Security\NotificationVoter;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

final class NotificationVoterTest extends TestCase
{
    public function testRecipientCanViewAndMarkRead(): void
    {
        $user = $this->user(1);
        $notification = Notification::create($user, NotificationType::INFO, 'Titre', 'Message');
        $voter = new NotificationVoter();
        $token = new UsernamePasswordToken($user, 'main', ['ROLE_USER']);

        self::assertSame(VoterInterface::ACCESS_GRANTED, $voter->vote($token, $notification, [NotificationVoter::VIEW]));
        self::assertSame(VoterInterface::ACCESS_GRANTED, $voter->vote($token, $notification, [NotificationVoter::MARK_READ]));
    }

    public function testForeignUserAndAdminAreDenied(): void
    {
        $owner = $this->user(1);
        $stranger = $this->user(2);
        $admin = $this->user(3, ['ROLE_ADMIN']);
        $notification = Notification::create($owner, NotificationType::ALERTE, 'Titre', 'Message');
        $voter = new NotificationVoter();

        $strangerToken = new UsernamePasswordToken($stranger, 'main', ['ROLE_USER']);
        $adminToken = new UsernamePasswordToken($admin, 'main', ['ROLE_ADMIN']);

        self::assertSame(VoterInterface::ACCESS_DENIED, $voter->vote($strangerToken, $notification, [NotificationVoter::VIEW]));
        self::assertSame(VoterInterface::ACCESS_DENIED, $voter->vote($adminToken, $notification, [NotificationVoter::MARK_READ]));
    }

    /** @param list<string> $roles */
    private function user(int $id, array $roles = ['ROLE_USER']): User
    {
        $user = $this->createMock(User::class);
        $user->method('getId')->willReturn($id);
        $user->method('getRoles')->willReturn($roles);
        $user->method('getUserIdentifier')->willReturn('user-'.$id.'@systra.local');

        return $user;
    }
}
