<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Old slugs of renamed entities (301 redirects).
 */
final class Version20261214143343 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add slug_redirects (old slugs of renamed projects/experiences redirect to the current URL)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE slug_redirects (id INT AUTO_INCREMENT NOT NULL, entity_class VARCHAR(255) NOT NULL, old_slug VARCHAR(255) NOT NULL, target_id INT NOT NULL, created DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX uniq_slug_redirect (entity_class, old_slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE slug_redirects');
    }
}
