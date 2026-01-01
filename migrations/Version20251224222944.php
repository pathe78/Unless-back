<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251224222944 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE enchere (id INT AUTO_INCREMENT NOT NULL, utilisateur_id_id INT NOT NULL, inscription_vente_id_id INT NOT NULL, INDEX IDX_38D1870FB981C689 (utilisateur_id_id), INDEX IDX_38D1870F9C240ECE (inscription_vente_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE enchere ADD CONSTRAINT FK_38D1870FB981C689 FOREIGN KEY (utilisateur_id_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE enchere ADD CONSTRAINT FK_38D1870F9C240ECE FOREIGN KEY (inscription_vente_id_id) REFERENCES inscription_vente (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE enchere DROP FOREIGN KEY FK_38D1870FB981C689');
        $this->addSql('ALTER TABLE enchere DROP FOREIGN KEY FK_38D1870F9C240ECE');
        $this->addSql('DROP TABLE enchere');
    }
}
