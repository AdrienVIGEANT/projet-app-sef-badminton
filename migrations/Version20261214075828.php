<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214075828 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE inscription_competition (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, date_inscription DATETIME NOT NULL, sportif_id INTEGER NOT NULL, competition_id INTEGER NOT NULL, inscrit_par_id INTEGER DEFAULT NULL, CONSTRAINT FK_427BB161FFB7083B FOREIGN KEY (sportif_id) REFERENCES utilisateur (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_427BB1617B39D312 FOREIGN KEY (competition_id) REFERENCES competition (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_427BB161957A3F1A FOREIGN KEY (inscrit_par_id) REFERENCES utilisateur (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_427BB161FFB7083B ON inscription_competition (sportif_id)');
        $this->addSql('CREATE INDEX IDX_427BB1617B39D312 ON inscription_competition (competition_id)');
        $this->addSql('CREATE INDEX IDX_427BB161957A3F1A ON inscription_competition (inscrit_par_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_inscription_sportif_competition ON inscription_competition (sportif_id, competition_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE inscription_competition');
    }
}
