<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260718230000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crée la table technique minimale de métadonnées du socle SYSTRA.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql(
            'CREATE TABLE application_metadata (
                id INT AUTO_INCREMENT NOT NULL,
                metadata_key VARCHAR(100) NOT NULL,
                metadata_value VARCHAR(255) NOT NULL,
                created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                UNIQUE INDEX UNIQ_APPLICATION_METADATA_KEY (metadata_key),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE application_metadata');
    }
}
