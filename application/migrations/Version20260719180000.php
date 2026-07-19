<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Phase 4 — Commit 2 : enrichissement du modèle Notification.
 *
 * NON APPLIQUÉE dans ce micro-lot. Application réservée après autorisation Kevin
 * (Commit 2.1 ou Commit 3).
 */
final class Version20260719180000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Enrichit notifications : lien interne, document, tâche, index lecture et type élargi.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE notifications ADD lien VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE notifications ADD document_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE notifications ADD tache_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE notifications MODIFY type VARCHAR(40) NOT NULL');
        $this->addSql('CREATE INDEX IDX_NOTIFICATION_USER_LUE ON notifications (destinataire_id, lue_le)');
        $this->addSql('CREATE INDEX IDX_NOTIFICATION_DOCUMENT ON notifications (document_id)');
        $this->addSql('CREATE INDEX IDX_NOTIFICATION_TACHE ON notifications (tache_id)');
        $this->addSql('ALTER TABLE notifications ADD CONSTRAINT FK_NOTIFICATION_DOCUMENT FOREIGN KEY (document_id) REFERENCES documents (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE notifications ADD CONSTRAINT FK_NOTIFICATION_TACHE FOREIGN KEY (tache_id) REFERENCES taches (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE notifications DROP FOREIGN KEY FK_NOTIFICATION_DOCUMENT');
        $this->addSql('ALTER TABLE notifications DROP FOREIGN KEY FK_NOTIFICATION_TACHE');
        $this->addSql('DROP INDEX IDX_NOTIFICATION_USER_LUE ON notifications');
        $this->addSql('DROP INDEX IDX_NOTIFICATION_DOCUMENT ON notifications');
        $this->addSql('DROP INDEX IDX_NOTIFICATION_TACHE ON notifications');
        $this->addSql('ALTER TABLE notifications DROP lien, DROP document_id, DROP tache_id');
        $this->addSql('ALTER TABLE notifications MODIFY type VARCHAR(30) NOT NULL');
    }
}
