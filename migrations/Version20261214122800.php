<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214122800 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add project links, role, duration and image gallery';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE project_images (id INT AUTO_INCREMENT NOT NULL, project_id INT NOT NULL, filename VARCHAR(255) NOT NULL, position INT NOT NULL, INDEX IDX_F7BB5520166D1F9C (project_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE project_images ADD CONSTRAINT FK_F7BB5520166D1F9C FOREIGN KEY (project_id) REFERENCES projects (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE projects ADD url VARCHAR(255) DEFAULT NULL, ADD repository_url VARCHAR(255) DEFAULT NULL, ADD role VARCHAR(255) DEFAULT NULL, ADD duration VARCHAR(100) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE project_images DROP FOREIGN KEY FK_F7BB5520166D1F9C');
        $this->addSql('DROP TABLE project_images');
        $this->addSql('ALTER TABLE projects DROP url, DROP repository_url, DROP role, DROP duration');
    }
}
