<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261004045829 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE requirement DROP FOREIGN KEY `FK_DB3F55506C1197C9`');
        $this->addSql('DROP INDEX IDX_DB3F55506C1197C9 ON requirement');
        $this->addSql('ALTER TABLE requirement CHANGE project_id_id project_id INT NOT NULL');
        $this->addSql('ALTER TABLE requirement ADD CONSTRAINT FK_DB3F5550166D1F9C FOREIGN KEY (project_id) REFERENCES project (id)');
        $this->addSql('CREATE INDEX IDX_DB3F5550166D1F9C ON requirement (project_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE requirement DROP FOREIGN KEY FK_DB3F5550166D1F9C');
        $this->addSql('DROP INDEX IDX_DB3F5550166D1F9C ON requirement');
        $this->addSql('ALTER TABLE requirement CHANGE project_id project_id_id INT NOT NULL');
        $this->addSql('ALTER TABLE requirement ADD CONSTRAINT `FK_DB3F55506C1197C9` FOREIGN KEY (project_id_id) REFERENCES project (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_DB3F55506C1197C9 ON requirement (project_id_id)');
    }
}
