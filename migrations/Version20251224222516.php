<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251224222516 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE inscription_vente (id INT AUTO_INCREMENT NOT NULL, cheval_id_id INT NOT NULL, vente_id_id INT NOT NULL, statut VARCHAR(255) NOT NULL, INDEX IDX_DAC37E016E902F5D (cheval_id_id), INDEX IDX_DAC37E016B55931E (vente_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE inscription_vente ADD CONSTRAINT FK_DAC37E016E902F5D FOREIGN KEY (cheval_id_id) REFERENCES cheval (id)');
        $this->addSql('ALTER TABLE inscription_vente ADD CONSTRAINT FK_DAC37E016B55931E FOREIGN KEY (vente_id_id) REFERENCES vente (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription_vente DROP FOREIGN KEY FK_DAC37E016E902F5D');
        $this->addSql('ALTER TABLE inscription_vente DROP FOREIGN KEY FK_DAC37E016B55931E');
        $this->addSql('DROP TABLE inscription_vente');
    }
}
