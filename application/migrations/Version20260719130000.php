<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Phase 1 — Organisation : champs User + alignement ROLE_SECRETARIAT.
 */
final class Version20260719130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute postnom, matricule, derniere_connexion et renomme ROLE_SECRETAIRE en ROLE_SECRETARIAT.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE utilisateurs ADD postnom VARCHAR(80) DEFAULT NULL, ADD matricule VARCHAR(40) DEFAULT NULL, ADD derniere_connexion DATETIME DEFAULT NULL');
        $this->addSql("UPDATE roles SET code = 'ROLE_SECRETARIAT', libelle = 'Secrétariat DANTIC' WHERE code = 'ROLE_SECRETAIRE'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE roles SET code = 'ROLE_SECRETAIRE', libelle = 'Secrétaire DANTIC' WHERE code = 'ROLE_SECRETARIAT'");
        $this->addSql('ALTER TABLE utilisateurs DROP postnom, DROP matricule, DROP derniere_connexion');
    }
}
