<?php

declare(strict_types=1);

namespace App\Tests\Unit\Security;

use App\Module\Organisation\Domain\Entity\Role;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Security\Domain\Service\RolePolicy;
use App\Module\Security\Infrastructure\Security\ValidationVoter;
use App\Shared\Domain\Exception\BusinessRuleViolation;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

final class RolePolicyTest extends TestCase
{
    public function testAdministratorCannotValidateWithOnlyRoleAdmin(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_ADMIN', 'Administrateur'));
        $this->expectException(BusinessRuleViolation::class);
        (new RolePolicy())->assertCanValidate($user, 1);
    }

    public function testAdministratorIsDeniedByValidationVoter(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_ADMIN', 'Administrateur'));
        $voter = new ValidationVoter(new RolePolicy());
        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());

        self::assertSame(
            VoterInterface::ACCESS_DENIED,
            $voter->vote($token, null, [ValidationVoter::VALIDATE_LEVEL_1]),
        );
    }

    public function testChefDeBureauIsLevelOneValidator(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_CHEF_BUREAU', 'Chef de bureau', 1));
        (new RolePolicy())->assertCanValidate($user, 1);

        $voter = new ValidationVoter(new RolePolicy());
        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        self::assertSame(
            VoterInterface::ACCESS_GRANTED,
            $voter->vote($token, null, [ValidationVoter::VALIDATE_LEVEL_1]),
        );
        self::assertSame(
            VoterInterface::ACCESS_DENIED,
            $voter->vote($token, null, [ValidationVoter::VALIDATE_LEVEL_2]),
        );
    }

    public function testChefDeDivisionIsLevelTwoValidator(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_CHEF_DIVISION', 'Chef de division', 2));
        (new RolePolicy())->assertCanValidate($user, 2);

        $voter = new ValidationVoter(new RolePolicy());
        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        self::assertSame(
            VoterInterface::ACCESS_GRANTED,
            $voter->vote($token, null, [ValidationVoter::VALIDATE_LEVEL_2]),
        );
    }

    public function testDirectriceIsFinalValidator(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_DIRECTRICE', 'Directrice', 3));
        (new RolePolicy())->assertCanValidate($user, 3);

        $voter = new ValidationVoter(new RolePolicy());
        $token = new UsernamePasswordToken($user, 'main', $user->getRoles());
        self::assertSame(
            VoterInterface::ACCESS_GRANTED,
            $voter->vote($token, null, [ValidationVoter::VALIDATE_FINAL]),
        );
    }

    public function testAuditorCannotDeclareBlockage(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_AUDITEUR', 'Auditeur'));
        $this->expectException(BusinessRuleViolation::class);
        (new RolePolicy())->assertCanBlock($user);
    }

    public function testTechnicalAdministratorCannotAccessBusinessDocuments(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_ADMIN', 'Administrateur'));
        $this->expectException(BusinessRuleViolation::class);
        (new RolePolicy())->assertCanAccessBusiness($user);
    }

    public function testAgentCannotAssignTask(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_AGENT', 'Agent'));
        $this->expectException(BusinessRuleViolation::class);
        (new RolePolicy())->assertCanAssign($user);
    }

    public function testSecretariatCanCreateDocument(): void
    {
        $user = (new User())->addRoleEntity(new Role('ROLE_SECRETARIAT', 'Secrétariat'));
        (new RolePolicy())->assertCanCreateDocument($user);
        self::assertTrue(true);
    }
}
