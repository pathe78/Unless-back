<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251224094748 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE cheval (id INT AUTO_INCREMENT NOT NULL, utilisateur_id_id INT NOT NULL, nom VARCHAR(255) NOT NULL, age INT NOT NULL, sexe VARCHAR(20) NOT NULL, taille NUMERIC(10, 0) NOT NULL, pedigree LONGTEXT NOT NULL, photo VARCHAR(255) DEFAULT NULL, INDEX IDX_F286849DB981C689 (utilisateur_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE cheval ADD CONSTRAINT FK_F286849DB981C689 FOREIGN KEY (utilisateur_id_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cheval DROP FOREIGN KEY FK_F286849DB981C689');
        $this->addSql('DROP TABLE cheval');
    }
}
