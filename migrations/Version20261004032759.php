<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261004032759 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE project (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, client VARCHAR(150) DEFAULT NULL, description LONGTEXT DEFAULT NULL, total_budget NUMERIC(12, 2) DEFAULT NULL, currency VARCHAR(10) DEFAULT NULL, methodology VARCHAR(50) DEFAULT NULL, status VARCHAR(50) NOT NULL, start_date DATE DEFAULT NULL, end_date DATE DEFAULT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE requirement (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, type VARCHAR(50) NOT NULL, priority VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL, project_id_id INT NOT NULL, INDEX IDX_DB3F55506C1197C9 (project_id_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sla_plan (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(150) NOT NULL, service_level_agreement LONGTEXT NOT NULL, maintenance_matrix LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, project_id INT DEFAULT NULL, INDEX IDX_8E1E6F0F166D1F9C (project_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sprint (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, goal LONGTEXT DEFAULT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, status VARCHAR(30) NOT NULL, project_id INT NOT NULL, INDEX IDX_EF8055B7166D1F9C (project_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, full_name VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE requirement ADD CONSTRAINT FK_DB3F55506C1197C9 FOREIGN KEY (project_id_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE sla_plan ADD CONSTRAINT FK_8E1E6F0F166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
        $this->addSql('ALTER TABLE sprint ADD CONSTRAINT FK_EF8055B7166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE requirement DROP FOREIGN KEY FK_DB3F55506C1197C9');
        $this->addSql('ALTER TABLE sla_plan DROP FOREIGN KEY FK_8E1E6F0F166D1F9C');
        $this->addSql('ALTER TABLE sprint DROP FOREIGN KEY FK_EF8055B7166D1F9C');
        $this->addSql('DROP TABLE project');
        $this->addSql('DROP TABLE requirement');
        $this->addSql('DROP TABLE sla_plan');
        $this->addSql('DROP TABLE sprint');
        $this->addSql('DROP TABLE user');
    }
}
