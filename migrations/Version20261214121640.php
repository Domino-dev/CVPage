<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214121640 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add is_enabled flag to projects';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE projects ADD is_enabled TINYINT(1) DEFAULT 0 NOT NULL');
        // existing projects stay visible on the site
        $this->addSql('UPDATE projects SET is_enabled = 1');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE projects DROP is_enabled');
    }
}
