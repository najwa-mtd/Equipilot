<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226165301 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE departement ADD nom VARCHAR(100) NOT NULL, ADD description LONGTEXT NOT NULL, DROP nom_dep, DROP description_dep');
        $this->addSql('ALTER TABLE equipe ADD nom VARCHAR(100) NOT NULL, ADD description LONGTEXT NOT NULL, DROP nom_eq, DROP description_eq');
        $this->addSql('ALTER TABLE projet ADD description LONGTEXT NOT NULL, ADD statut VARCHAR(20) NOT NULL, DROP nom_pr, DROP description_pr, CHANGE statut_pr nom VARCHAR(150) NOT NULL');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY `FK_93872075FB88E14F`');
        $this->addSql('ALTER TABLE tache ADD description LONGTEXT NOT NULL, ADD statut VARCHAR(20) NOT NULL, DROP description_ta, DROP statut_ta, CHANGE titre titre VARCHAR(150) NOT NULL');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES `user` (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE user ADD roles JSON NOT NULL, ADD password VARCHAR(255) NOT NULL, DROP role, CHANGE email email VARCHAR(180) NOT NULL, CHANGE telephone telephone VARCHAR(20) NOT NULL, CHANGE poste poste VARCHAR(100) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON user (email)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE departement ADD nom_dep VARCHAR(200) NOT NULL, ADD description_dep VARCHAR(255) NOT NULL, DROP nom, DROP description');
        $this->addSql('ALTER TABLE equipe ADD nom_eq VARCHAR(255) NOT NULL, ADD description_eq VARCHAR(255) NOT NULL, DROP nom, DROP description');
        $this->addSql('ALTER TABLE projet ADD nom_pr VARCHAR(255) NOT NULL, ADD description_pr VARCHAR(255) NOT NULL, DROP description, DROP statut, CHANGE nom statut_pr VARCHAR(150) NOT NULL');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_93872075FB88E14F');
        $this->addSql('ALTER TABLE tache ADD description_ta VARCHAR(255) NOT NULL, ADD statut_ta VARCHAR(100) NOT NULL, DROP description, DROP statut, CHANGE titre titre VARCHAR(200) NOT NULL');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT `FK_93872075FB88E14F` FOREIGN KEY (utilisateur_id) REFERENCES user (id)');
        $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAIL ON `user`');
        $this->addSql('ALTER TABLE `user` ADD role VARCHAR(150) NOT NULL, DROP roles, DROP password, CHANGE email email VARCHAR(500) NOT NULL, CHANGE telephone telephone VARCHAR(255) NOT NULL, CHANGE poste poste VARCHAR(255) NOT NULL');
    }
}
