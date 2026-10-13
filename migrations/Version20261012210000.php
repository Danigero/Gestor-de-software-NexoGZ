<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261012210000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Remove the unused role_title and color columns from users.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP role_title, DROP color');
    }

    public function down(Schema $schema): void
    {
        $this->addSql("ALTER TABLE user ADD role_title VARCHAR(100) DEFAULT 'Usuario' NOT NULL, ADD color VARCHAR(50) DEFAULT '' NOT NULL");
        $this->addSql('ALTER TABLE user ALTER role_title DROP DEFAULT, ALTER color DROP DEFAULT');
    }
}
