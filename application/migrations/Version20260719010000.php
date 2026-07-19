<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260719010000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crée les modules métier, la sécurité, le workflow et les données de démonstration du MVP SYSTRA.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("CREATE TABLE bureaux (
            id INT AUTO_INCREMENT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            code VARCHAR(30) NOT NULL,
            nom VARCHAR(150) NOT NULL,
            actif TINYINT(1) DEFAULT 1 NOT NULL,
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            updated_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_BUREAU_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_BUREAU_CODE (code),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE permissions (
            id INT AUTO_INCREMENT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            code VARCHAR(80) NOT NULL,
            libelle VARCHAR(150) NOT NULL,
            UNIQUE INDEX UNIQ_PERMISSION_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_PERMISSION_CODE (code),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE roles (
            id INT AUTO_INCREMENT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            code VARCHAR(60) NOT NULL,
            libelle VARCHAR(120) NOT NULL,
            niveau_validation INT DEFAULT NULL,
            UNIQUE INDEX UNIQ_ROLE_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_ROLE_CODE (code),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE roles_permissions (
            role_id INT NOT NULL,
            permission_id INT NOT NULL,
            INDEX IDX_ROLE_PERMISSION_ROLE (role_id),
            INDEX IDX_ROLE_PERMISSION_PERMISSION (permission_id),
            PRIMARY KEY(role_id, permission_id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE utilisateurs (
            id INT AUTO_INCREMENT NOT NULL,
            bureau_id INT DEFAULT NULL,
            public_id VARCHAR(32) NOT NULL,
            email VARCHAR(180) NOT NULL,
            password VARCHAR(255) NOT NULL,
            nom VARCHAR(80) NOT NULL,
            prenom VARCHAR(80) NOT NULL,
            fonction VARCHAR(140) DEFAULT NULL,
            actif TINYINT(1) DEFAULT 1 NOT NULL,
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            updated_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_USER_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_USER_EMAIL (email),
            INDEX IDX_USER_BUREAU (bureau_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE utilisateurs_roles (
            user_id INT NOT NULL,
            role_id INT NOT NULL,
            INDEX IDX_USER_ROLE_USER (user_id),
            INDEX IDX_USER_ROLE_ROLE (role_id),
            PRIMARY KEY(user_id, role_id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE types_documents (
            id INT AUTO_INCREMENT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            code VARCHAR(40) NOT NULL,
            libelle VARCHAR(150) NOT NULL,
            validation_requise TINYINT(1) DEFAULT 1 NOT NULL,
            actif TINYINT(1) DEFAULT 1 NOT NULL,
            UNIQUE INDEX UNIQ_TYPE_DOCUMENT_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_TYPE_DOCUMENT_CODE (code),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE documents (
            id INT AUTO_INCREMENT NOT NULL,
            type_document_id INT NOT NULL,
            bureau_courant_id INT NOT NULL,
            cree_par_id INT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            reference VARCHAR(60) NOT NULL,
            designation VARCHAR(255) NOT NULL,
            provenance VARCHAR(180) NOT NULL,
            destination VARCHAR(180) NOT NULL,
            date_reception DATE NOT NULL COMMENT '(DC2Type:date_immutable)',
            statut_courant VARCHAR(40) NOT NULL,
            statut_avant_blocage VARCHAR(40) DEFAULT NULL,
            niveau_validation INT DEFAULT 0 NOT NULL,
            cloture_le DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            updated_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_DOCUMENT_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_DOCUMENT_REFERENCE (reference),
            INDEX IDX_DOCUMENT_TYPE (type_document_id),
            INDEX IDX_DOCUMENT_BUREAU (bureau_courant_id),
            INDEX IDX_DOCUMENT_CREATOR (cree_par_id),
            INDEX idx_document_reference (reference),
            INDEX idx_document_statut (statut_courant),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE taches (
            id INT AUTO_INCREMENT NOT NULL,
            document_id INT NOT NULL,
            responsable_officiel_id INT NOT NULL,
            executant_reel_id INT DEFAULT NULL,
            public_id VARCHAR(32) NOT NULL,
            motif_ecart VARCHAR(30) DEFAULT NULL,
            priorite VARCHAR(20) NOT NULL,
            echeance DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
            statut VARCHAR(40) NOT NULL,
            demarree_le DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
            transmise_le DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            updated_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_TASK_PUBLIC_ID (public_id),
            UNIQUE INDEX UNIQ_TASK_DOCUMENT (document_id),
            INDEX IDX_TASK_OFFICIAL (responsable_officiel_id),
            INDEX IDX_TASK_ACTUAL (executant_reel_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE validations (
            id INT AUTO_INCREMENT NOT NULL,
            document_id INT NOT NULL,
            validateur_id INT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            niveau INT NOT NULL,
            decision VARCHAR(20) NOT NULL,
            motif LONGTEXT DEFAULT NULL,
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_VALIDATION_PUBLIC_ID (public_id),
            INDEX IDX_VALIDATION_DOCUMENT (document_id),
            INDEX IDX_VALIDATION_USER (validateur_id),
            INDEX idx_validation_document_niveau (document_id, niveau),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE historique_actions (
            id INT AUTO_INCREMENT NOT NULL,
            document_id INT NOT NULL,
            tache_id INT DEFAULT NULL,
            acteur_id INT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            type_evenement VARCHAR(40) NOT NULL,
            action VARCHAR(80) NOT NULL,
            ancien_statut VARCHAR(40) DEFAULT NULL,
            nouveau_statut VARCHAR(40) NOT NULL,
            motif LONGTEXT DEFAULT NULL,
            observation LONGTEXT DEFAULT NULL,
            adresse_ip VARCHAR(45) DEFAULT NULL,
            user_agent VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_HISTORY_PUBLIC_ID (public_id),
            INDEX IDX_HISTORY_DOCUMENT (document_id),
            INDEX IDX_HISTORY_TASK (tache_id),
            INDEX IDX_HISTORY_ACTOR (acteur_id),
            INDEX idx_historique_document_date (document_id, created_at),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql("CREATE TABLE notifications (
            id INT AUTO_INCREMENT NOT NULL,
            destinataire_id INT NOT NULL,
            public_id VARCHAR(32) NOT NULL,
            titre VARCHAR(160) NOT NULL,
            message LONGTEXT NOT NULL,
            type VARCHAR(30) NOT NULL,
            lue_le DATETIME DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)',
            created_at DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)',
            UNIQUE INDEX UNIQ_NOTIFICATION_PUBLIC_ID (public_id),
            INDEX IDX_NOTIFICATION_USER (destinataire_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB");

        $this->addSql('ALTER TABLE roles_permissions ADD CONSTRAINT FK_ROLE_PERMISSION_ROLE FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE roles_permissions ADD CONSTRAINT FK_ROLE_PERMISSION_PERMISSION FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateurs ADD CONSTRAINT FK_USER_BUREAU FOREIGN KEY (bureau_id) REFERENCES bureaux (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE utilisateurs_roles ADD CONSTRAINT FK_USER_ROLE_USER FOREIGN KEY (user_id) REFERENCES utilisateurs (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE utilisateurs_roles ADD CONSTRAINT FK_USER_ROLE_ROLE FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE documents ADD CONSTRAINT FK_DOCUMENT_TYPE FOREIGN KEY (type_document_id) REFERENCES types_documents (id)');
        $this->addSql('ALTER TABLE documents ADD CONSTRAINT FK_DOCUMENT_BUREAU FOREIGN KEY (bureau_courant_id) REFERENCES bureaux (id)');
        $this->addSql('ALTER TABLE documents ADD CONSTRAINT FK_DOCUMENT_CREATOR FOREIGN KEY (cree_par_id) REFERENCES utilisateurs (id)');
        $this->addSql('ALTER TABLE taches ADD CONSTRAINT FK_TASK_DOCUMENT FOREIGN KEY (document_id) REFERENCES documents (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE taches ADD CONSTRAINT FK_TASK_OFFICIAL FOREIGN KEY (responsable_officiel_id) REFERENCES utilisateurs (id)');
        $this->addSql('ALTER TABLE taches ADD CONSTRAINT FK_TASK_ACTUAL FOREIGN KEY (executant_reel_id) REFERENCES utilisateurs (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE validations ADD CONSTRAINT FK_VALIDATION_DOCUMENT FOREIGN KEY (document_id) REFERENCES documents (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE validations ADD CONSTRAINT FK_VALIDATION_USER FOREIGN KEY (validateur_id) REFERENCES utilisateurs (id)');
        $this->addSql('ALTER TABLE historique_actions ADD CONSTRAINT FK_HISTORY_DOCUMENT FOREIGN KEY (document_id) REFERENCES documents (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE historique_actions ADD CONSTRAINT FK_HISTORY_TASK FOREIGN KEY (tache_id) REFERENCES taches (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE historique_actions ADD CONSTRAINT FK_HISTORY_ACTOR FOREIGN KEY (acteur_id) REFERENCES utilisateurs (id)');
        $this->addSql('ALTER TABLE notifications ADD CONSTRAINT FK_NOTIFICATION_USER FOREIGN KEY (destinataire_id) REFERENCES utilisateurs (id) ON DELETE CASCADE');

        $this->seedReferenceData();
    }

    private function seedReferenceData(): void
    {
        $this->addSql("INSERT INTO bureaux (public_id, code, nom, actif, created_at, updated_at) VALUES
            (MD5('bureau-secretariat'), 'SECRETARIAT', 'Secrétariat DANTIC', 1, NOW(), NOW()),
            (MD5('bureau-archives'), 'ARCHIVES', 'Bureau Archives', 1, NOW(), NOW()),
            (MD5('bureau-reseau'), 'RESEAUX_SYSTEMES', 'Bureau Réseaux et Systèmes', 1, NOW(), NOW()),
            (MD5('bureau-applications'), 'APPLICATIONS', 'Bureau Applications', 1, NOW(), NOW()),
            (MD5('bureau-direction'), 'DIRECTION', 'Direction DANTIC', 1, NOW(), NOW())");

        $this->addSql("INSERT INTO permissions (public_id, code, libelle) VALUES
            (MD5('permission-doc-create'), 'DOCUMENT_CREATE', 'Enregistrer un document'),
            (MD5('permission-task-assign'), 'TASK_ASSIGN', 'Affecter une tâche'),
            (MD5('permission-task-process'), 'TASK_PROCESS', 'Traiter une tâche'),
            (MD5('permission-validation'), 'VALIDATION_DECIDE', 'Prendre une décision de validation'),
            (MD5('permission-history-read'), 'HISTORY_READ', 'Consulter l’historique'),
            (MD5('permission-admin'), 'ADMIN_MANAGE', 'Administrer le système')");

        $this->addSql("INSERT INTO roles (public_id, code, libelle, niveau_validation) VALUES
            (MD5('role-secretaire'), 'ROLE_SECRETAIRE', 'Secrétaire DANTIC', NULL),
            (MD5('role-agent'), 'ROLE_AGENT', 'Agent', NULL),
            (MD5('role-chef-bureau'), 'ROLE_CHEF_BUREAU', 'Chef de bureau', 1),
            (MD5('role-chef-division'), 'ROLE_CHEF_DIVISION', 'Chef de division', 2),
            (MD5('role-secretaire-direction'), 'ROLE_SECRETAIRE_DIRECTION', 'Secrétaire de la directrice', NULL),
            (MD5('role-directrice'), 'ROLE_DIRECTRICE', 'Directrice', 3),
            (MD5('role-admin'), 'ROLE_ADMIN', 'Administrateur système', NULL),
            (MD5('role-auditeur'), 'ROLE_AUDITEUR', 'Auditeur lecture seule', NULL),
            (MD5('role-systeme'), 'ROLE_SYSTEME', 'Automate système', NULL)");

        $this->addSql("INSERT INTO roles_permissions (role_id, permission_id)
            SELECT r.id, p.id FROM roles r JOIN permissions p
            WHERE (r.code IN ('ROLE_SECRETAIRE','ROLE_SECRETAIRE_DIRECTION') AND p.code IN ('DOCUMENT_CREATE','HISTORY_READ'))
               OR (r.code = 'ROLE_AGENT' AND p.code IN ('TASK_PROCESS','HISTORY_READ'))
               OR (r.code IN ('ROLE_CHEF_BUREAU','ROLE_CHEF_DIVISION','ROLE_DIRECTRICE') AND p.code IN ('TASK_ASSIGN','VALIDATION_DECIDE','HISTORY_READ'))
               OR (r.code = 'ROLE_ADMIN' AND p.code = 'ADMIN_MANAGE')
               OR (r.code = 'ROLE_AUDITEUR' AND p.code = 'HISTORY_READ')");

        $this->addSql("INSERT INTO types_documents (public_id, code, libelle, validation_requise, actif) VALUES
            (MD5('type-note'), 'NOTE_ADMINISTRATIVE', 'Note administrative / dossier à valider', 1, 1),
            (MD5('type-accuse'), 'COURRIER_SIMPLE', 'Accusé de réception / courrier simple', 0, 1),
            (MD5('type-stage'), 'DEMANDE_STAGE', 'Demande de stage', 1, 1)");

        $hashUser = '$2y$12$xsVG3Wh9t47zceeOiIZQEeoz8e58JjDyjEleqgg/VABJoNwYZknV6';
        $hashAdmin = '$2y$12$xVeAwO.kWAPD5uA6jnFGaOCnElprBtGHgxckGnUUEYn76K6SB81pC';

        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-admin'), 'admin@systra.local', '$hashAdmin', 'Système', 'Administrateur', 'Administrateur technique', 1, NOW(), NOW() FROM bureaux b WHERE b.code='DIRECTION'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-secretary'), 'secretaire@systra.local', '$hashUser', 'DANTIC', 'Secrétaire', 'Secrétaire DANTIC', 1, NOW(), NOW() FROM bureaux b WHERE b.code='SECRETARIAT'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-agent'), 'agent@systra.local', '$hashUser', 'Kabamba', 'Patrick', 'Agent du Bureau Applications', 1, NOW(), NOW() FROM bureaux b WHERE b.code='APPLICATIONS'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-chief-office'), 'chef.bureau@systra.local', '$hashUser', 'Junior', 'Chef de bureau', 'Chef de Bureau Applications', 1, NOW(), NOW() FROM bureaux b WHERE b.code='APPLICATIONS'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-chief-division'), 'chef.division@systra.local', '$hashUser', 'NTIC', 'Chef de division', 'Chef de Division NTIC', 1, NOW(), NOW() FROM bureaux b WHERE b.code='DIRECTION'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-director'), 'directrice@systra.local', '$hashUser', 'DANTIC', 'Directrice', 'Directrice de la DANTIC', 1, NOW(), NOW() FROM bureaux b WHERE b.code='DIRECTION'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-secretary-director'), 'secretaire.direction@systra.local', '$hashUser', 'Direction', 'Secrétaire', 'Secrétaire de la directrice', 1, NOW(), NOW() FROM bureaux b WHERE b.code='DIRECTION'");
        $this->addSql("INSERT INTO utilisateurs (bureau_id, public_id, email, password, nom, prenom, fonction, actif, created_at, updated_at)
            SELECT b.id, MD5('user-system'), 'systeme@systra.local', '$hashUser', 'Automate', 'SYSTRA', 'Compte technique non interactif', 0, NOW(), NOW() FROM bureaux b WHERE b.code='DIRECTION'");

        $this->addSql("INSERT INTO utilisateurs_roles (user_id, role_id)
            SELECT u.id, r.id FROM utilisateurs u JOIN roles r ON
                (u.email='admin@systra.local' AND r.code='ROLE_ADMIN') OR
                (u.email='secretaire@systra.local' AND r.code='ROLE_SECRETAIRE') OR
                (u.email='agent@systra.local' AND r.code='ROLE_AGENT') OR
                (u.email='chef.bureau@systra.local' AND r.code='ROLE_CHEF_BUREAU') OR
                (u.email='chef.division@systra.local' AND r.code='ROLE_CHEF_DIVISION') OR
                (u.email='directrice@systra.local' AND r.code='ROLE_DIRECTRICE') OR
                (u.email='secretaire.direction@systra.local' AND r.code='ROLE_SECRETAIRE_DIRECTION') OR
                (u.email='systeme@systra.local' AND r.code='ROLE_SYSTEME')");

        $this->addSql("INSERT INTO documents (type_document_id, bureau_courant_id, cree_par_id, public_id, reference, designation, provenance, destination, date_reception, statut_courant, statut_avant_blocage, niveau_validation, created_at, updated_at)
            SELECT t.id, b.id, u.id, MD5('demo-document-1'), CONCAT('DANTIC-', DATE_FORMAT(NOW(), '%Y%m%d'), '-000001'), 'Note administrative relative à la maintenance du secrétariat', 'Secrétariat DANTIC', 'Bureau Applications', CURDATE(), 'AFFECTE', NULL, 0, NOW(), NOW()
            FROM types_documents t, bureaux b, utilisateurs u WHERE t.code='NOTE_ADMINISTRATIVE' AND b.code='APPLICATIONS' AND u.email='secretaire@systra.local'");

        $this->addSql("INSERT INTO taches (document_id, responsable_officiel_id, executant_reel_id, public_id, motif_ecart, priorite, echeance, statut, created_at, updated_at)
            SELECT d.id, ro.id, er.id, MD5('demo-task-1'), 'APPUI', 'HAUTE', DATE_ADD(NOW(), INTERVAL 5 DAY), 'AFFECTEE', NOW(), NOW()
            FROM documents d, utilisateurs ro, utilisateurs er WHERE d.public_id=MD5('demo-document-1') AND ro.email='chef.bureau@systra.local' AND er.email='agent@systra.local'");

        $this->addSql("INSERT INTO historique_actions (document_id, tache_id, acteur_id, public_id, type_evenement, action, ancien_statut, nouveau_statut, motif, observation, created_at)
            SELECT d.id, NULL, u.id, MD5('demo-history-1'), 'RECEPTION', 'Réception et enregistrement du document', NULL, 'ENREGISTRE', NULL, 'Donnée fictive de démonstration', DATE_SUB(NOW(), INTERVAL 2 HOUR)
            FROM documents d, utilisateurs u WHERE d.public_id=MD5('demo-document-1') AND u.email='secretaire@systra.local'");
        $this->addSql("INSERT INTO historique_actions (document_id, tache_id, acteur_id, public_id, type_evenement, action, ancien_statut, nouveau_statut, motif, observation, created_at)
            SELECT d.id, t.id, u.id, MD5('demo-history-2'), 'AFFECTATION', 'Affectation de la tâche', 'MIS_EN_ACTION', 'AFFECTE', 'Appui', 'Responsable officiel et exécutant réel distingués', DATE_SUB(NOW(), INTERVAL 1 HOUR)
            FROM documents d, taches t, utilisateurs u WHERE d.public_id=MD5('demo-document-1') AND t.document_id=d.id AND u.email='chef.bureau@systra.local'");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE notifications');
        $this->addSql('DROP TABLE historique_actions');
        $this->addSql('DROP TABLE validations');
        $this->addSql('DROP TABLE taches');
        $this->addSql('DROP TABLE documents');
        $this->addSql('DROP TABLE types_documents');
        $this->addSql('DROP TABLE utilisateurs_roles');
        $this->addSql('DROP TABLE utilisateurs');
        $this->addSql('DROP TABLE roles_permissions');
        $this->addSql('DROP TABLE roles');
        $this->addSql('DROP TABLE permissions');
        $this->addSql('DROP TABLE bureaux');
    }
}
