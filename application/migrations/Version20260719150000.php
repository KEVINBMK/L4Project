<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Phase 2 — Documents & tâches : champs additifs, compteur de références, type Autre.
 */
final class Version20260719150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Enrichit documents/tâches/types, compteur DANTIC/YEAR/NNNN, élargit public_id, ajoute TRANSMISE (enum applicatif).';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE document_reference_counters (annee INT NOT NULL, dernier_numero INT NOT NULL, PRIMARY KEY(annee)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE types_documents ADD description LONGTEXT DEFAULT NULL, ADD ordre_affichage INT DEFAULT 0 NOT NULL');
        $this->addSql("INSERT INTO types_documents (public_id, code, libelle, description, validation_requise, actif, ordre_affichage)
            SELECT MD5('type-autre-admin'), 'AUTRE_ADMINISTRATIF', 'Autre document administratif', 'Type générique administratif', 0, 1, 40
            FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM types_documents WHERE code = 'AUTRE_ADMINISTRATIF')");
        $this->addSql("UPDATE types_documents SET ordre_affichage = 10 WHERE code = 'NOTE_ADMINISTRATIVE'");
        $this->addSql("UPDATE types_documents SET ordre_affichage = 20, libelle = 'Accusé de réception' WHERE code = 'COURRIER_SIMPLE'");
        $this->addSql("UPDATE types_documents SET ordre_affichage = 30 WHERE code = 'DEMANDE_STAGE'");

        $this->addSql('ALTER TABLE documents ADD bureau_origine_id INT DEFAULT NULL, ADD niveau_confidentialite VARCHAR(20) DEFAULT \'INTERNE\' NOT NULL, ADD observation LONGTEXT DEFAULT NULL');
        $this->addSql('UPDATE documents SET bureau_origine_id = bureau_courant_id WHERE bureau_origine_id IS NULL');
        $this->addSql('ALTER TABLE documents ADD CONSTRAINT FK_DOC_BUREAU_ORIGINE FOREIGN KEY (bureau_origine_id) REFERENCES bureaux (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_DOCUMENT_BUREAU_ORIGINE ON documents (bureau_origine_id)');

        $this->addSql('ALTER TABLE taches ADD titre VARCHAR(180) DEFAULT \'\' NOT NULL, ADD description LONGTEXT DEFAULT NULL, ADD bureau_responsable_id INT DEFAULT NULL, ADD createur_id INT DEFAULT NULL');
        $this->addSql('UPDATE taches t INNER JOIN documents d ON d.id = t.document_id SET t.titre = CONCAT(\'Traitement — \', d.reference), t.bureau_responsable_id = d.bureau_courant_id');
        $this->addSql('ALTER TABLE taches ADD CONSTRAINT FK_TASK_BUREAU_RESP FOREIGN KEY (bureau_responsable_id) REFERENCES bureaux (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE taches ADD CONSTRAINT FK_TASK_CREATEUR FOREIGN KEY (createur_id) REFERENCES utilisateurs (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_TASK_BUREAU_RESP ON taches (bureau_responsable_id)');
        $this->addSql('CREATE INDEX IDX_TASK_CREATEUR ON taches (createur_id)');

        // Élargissement additif des public_id (anciennes valeurs hex 32 conservées).
        $this->addSql('ALTER TABLE utilisateurs MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE bureaux MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE roles MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE permissions MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE types_documents MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE documents MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE taches MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE historique_actions MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE validations MODIFY public_id VARCHAR(36) NOT NULL');
        $this->addSql('ALTER TABLE notifications MODIFY public_id VARCHAR(36) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE documents DROP FOREIGN KEY FK_DOC_BUREAU_ORIGINE');
        $this->addSql('DROP INDEX IDX_DOCUMENT_BUREAU_ORIGINE ON documents');
        $this->addSql('ALTER TABLE documents DROP bureau_origine_id, DROP niveau_confidentialite, DROP observation');

        $this->addSql('ALTER TABLE taches DROP FOREIGN KEY FK_TASK_BUREAU_RESP');
        $this->addSql('ALTER TABLE taches DROP FOREIGN KEY FK_TASK_CREATEUR');
        $this->addSql('DROP INDEX IDX_TASK_BUREAU_RESP ON taches');
        $this->addSql('DROP INDEX IDX_TASK_CREATEUR ON taches');
        $this->addSql('ALTER TABLE taches DROP titre, DROP description, DROP bureau_responsable_id, DROP createur_id');

        $this->addSql('ALTER TABLE types_documents DROP description, DROP ordre_affichage');
        $this->addSql('DELETE FROM types_documents WHERE code = \'AUTRE_ADMINISTRATIF\'');
        $this->addSql('DROP TABLE document_reference_counters');
    }
}
