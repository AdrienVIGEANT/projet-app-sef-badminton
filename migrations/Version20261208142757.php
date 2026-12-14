<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208142757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE commentaire_objectif (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, contenu CLOB NOT NULL, cree_le DATETIME NOT NULL, objectif_id INTEGER NOT NULL, auteur_id INTEGER NOT NULL, CONSTRAINT FK_10E9A08D157D1AD4 FOREIGN KEY (objectif_id) REFERENCES objectif (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_10E9A08D60BB6FE6 FOREIGN KEY (auteur_id) REFERENCES utilisateur (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_10E9A08D157D1AD4 ON commentaire_objectif (objectif_id)');
        $this->addSql('CREATE INDEX IDX_10E9A08D60BB6FE6 ON commentaire_objectif (auteur_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE commentaire_objectif');
    }
}
