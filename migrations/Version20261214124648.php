<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214124648 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add open-to-work switch to profile';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE profile ADD open_to_work TINYINT(1) DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE profile DROP open_to_work');
    }
}
