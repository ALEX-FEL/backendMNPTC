<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251104104553 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE core_service ADD is_direction TINYINT(1) DEFAULT 0 NOT NULL, ADD is_visible_in_transmission TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('DROP INDEX idx_user_search ON core_users');
        $this->addSql('CREATE INDEX idx_user_search ON core_users (search)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE core_service DROP is_direction, DROP is_visible_in_transmission');
        $this->addSql('DROP INDEX idx_user_search ON core_users');
        $this->addSql('CREATE INDEX idx_user_search ON core_users (search(768))');
    }
}
