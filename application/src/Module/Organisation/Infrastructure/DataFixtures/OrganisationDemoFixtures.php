<?php

declare(strict_types=1);

namespace App\Module\Organisation\Infrastructure\DataFixtures;

use App\Module\Organisation\Domain\Entity\Bureau;
use App\Module\Organisation\Domain\Entity\Role;
use App\Module\Organisation\Domain\Entity\User;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\BureauRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\RoleRepository;
use App\Module\Organisation\Infrastructure\Persistence\Doctrine\UserRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Données de démonstration locales. Ne jamais charger automatiquement sur une base peuplée.
 */
final class OrganisationDemoFixtures
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserRepository $users,
        private readonly BureauRepository $bureaux,
        private readonly RoleRepository $roles,
    ) {
    }

    public function hasExistingUsers(): bool
    {
        return $this->users->count([]) > 0;
    }

    /**
     * @return list<string>
     */
    public function load(): array
    {
        if ($this->hasExistingUsers()) {
            throw new \RuntimeException('Des utilisateurs existent déjà. Chargement des fixtures refusé.');
        }

        $bureaux = $this->ensureBureaux();
        $roles = $this->ensureRoles();
        $messages = [];

        $definitions = [
            ['admin@systra.local', 'Admin', null, 'Système', 'Administrateur technique', 'DIRECTION', ['ROLE_ADMIN'], 'Admin123!'],
            ['secretaire@systra.local', 'Marie', 'Kabasele', 'Secrétariat', 'Agent du secrétariat', 'SECRETARIAT', ['ROLE_SECRETARIAT'], 'Systra123!'],
            ['agent@systra.local', 'Jean', 'Mbuyi', 'Agent', 'Agent métier', 'APPLICATIONS', ['ROLE_AGENT'], 'Systra123!'],
            ['chef.bureau@systra.local', 'Paul', 'Ilunga', 'Chef', 'Chef de bureau', 'RESEAUX_SYSTEMES', ['ROLE_CHEF_BUREAU'], 'Systra123!'],
            ['chef.division@systra.local', 'Claire', 'Mwamba', 'Chef', 'Chef de division', 'DIRECTION', ['ROLE_CHEF_DIVISION'], 'Systra123!'],
            ['directrice@systra.local', 'Amina', 'Tshibanda', 'Directrice', 'Directrice DANTIC', 'DIRECTION', ['ROLE_DIRECTRICE'], 'Systra123!'],
        ];

        foreach ($definitions as [$email, $prenom, $postnom, $nom, $fonction, $bureauCode, $roleCodes, $password]) {
            $user = (new User())
                ->setEmail($email)
                ->setPrenom($prenom)
                ->setPostnom($postnom)
                ->setNom($nom)
                ->setFonction($fonction)
                ->setBureau($bureaux[$bureauCode])
                ->setActif(true);
            foreach ($roleCodes as $roleCode) {
                $user->addRoleEntity($roles[$roleCode]);
            }
            $this->users->hashPassword($user, $password);
            $this->entityManager->persist($user);
            $messages[] = sprintf('%s (%s)', $email, implode(', ', $roleCodes));
        }

        $this->entityManager->flush();

        return $messages;
    }

    /** @return array<string, Bureau> */
    private function ensureBureaux(): array
    {
        $defs = [
            'SECRETARIAT' => 'Secrétariat DANTIC',
            'RESEAUX_SYSTEMES' => 'Bureau Réseaux et Systèmes',
            'APPLICATIONS' => 'Bureau Applications',
            'ARCHIVES' => 'Bureau Archives',
            'DIRECTION' => 'Direction',
        ];
        $result = [];
        foreach ($defs as $code => $nom) {
            $bureau = $this->bureaux->findOneBy(['code' => $code]);
            if (!$bureau) {
                $bureau = new Bureau($code, $nom);
                $this->entityManager->persist($bureau);
            }
            $result[$code] = $bureau;
        }
        $this->entityManager->flush();

        return $result;
    }

    /** @return array<string, Role> */
    private function ensureRoles(): array
    {
        $defs = [
            'ROLE_ADMIN' => ['Administrateur technique', null],
            'ROLE_SECRETARIAT' => ['Secrétariat DANTIC', null],
            'ROLE_AGENT' => ['Agent métier', null],
            'ROLE_CHEF_BUREAU' => ['Chef de bureau', 1],
            'ROLE_CHEF_DIVISION' => ['Chef de division', 2],
            'ROLE_DIRECTRICE' => ['Directrice', 3],
        ];
        $result = [];
        foreach ($defs as $code => [$libelle, $niveau]) {
            $role = $this->roles->findOneBy(['code' => $code]);
            if (!$role) {
                $role = new Role($code, $libelle, $niveau);
                $this->entityManager->persist($role);
            }
            $result[$code] = $role;
        }
        $this->entityManager->flush();

        return $result;
    }
}
