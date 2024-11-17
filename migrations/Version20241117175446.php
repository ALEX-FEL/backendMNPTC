<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241117175446 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `core_accesses` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) NOT NULL, `description` VARCHAR(255) DEFAULT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(510) DEFAULT NULL, INDEX IDX_SEARCH_ACCESS (search), UNIQUE INDEX IDX_UNIQ_IDENTIFIER_NAME_ACCESS (`name`), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_apps` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) NOT NULL, `description` VARCHAR(255) DEFAULT NULL, `is_activated` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(510) DEFAULT NULL, INDEX IDX_SEARCH_APP (search), UNIQUE INDEX IDX_UNIQ_IDENTIFIER_NAME_APP (`name`), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_files` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) NOT NULL, `path` VARCHAR(255) NOT NULL, `type` VARCHAR(255) DEFAULT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(765) DEFAULT NULL, INDEX IDX_SEARCH_FILE (search), UNIQUE INDEX IDX_UNIQ_IDENTIFIER_NAME_FILE (`name`), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_logs` (`id` INT AUTO_INCREMENT NOT NULL, `level` VARCHAR(50) NOT NULL, `message` LONGTEXT NOT NULL, `context` JSON DEFAULT NULL, `channel` VARCHAR(100) DEFAULT \'default\' NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(1000) DEFAULT NULL, `core_user_id` INT DEFAULT NULL, INDEX IDX_USER_ID_USER_LOG (core_user_id), INDEX IDX_SEARCH_LOG (search), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_role_accesses` (`id` INT AUTO_INCREMENT NOT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `core_role_id` INT NOT NULL, `core_access_id` INT NOT NULL, INDEX IDX_ROLE_ID_ROLE_ACCESS (core_role_id), INDEX IDX_ACCESS_ID_ROLE_ACCESS (core_access_id), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_roles` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) NOT NULL, `description` VARCHAR(255) DEFAULT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(510) DEFAULT NULL, INDEX IDX_SEARCH_ROLE (search), UNIQUE INDEX IDX_UNIQ_IDENTIFIER_NAME_ROLE (`name`), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_user_roles` (`id` INT AUTO_INCREMENT NOT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `core_user_id` INT NOT NULL, `core_role_id` INT NOT NULL, INDEX IDX_USER_ID_USER_ROLE (core_user_id), INDEX IDX_ROLE_ID_USER_ROLE (core_role_id), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `core_users` (`id` INT AUTO_INCREMENT NOT NULL, `username` VARCHAR(100) NOT NULL, roles JSON NOT NULL, `password` VARCHAR(255) NOT NULL, `email` VARCHAR(100) DEFAULT NULL, `last_name` VARCHAR(100) NOT NULL, `first_name` VARCHAR(100) DEFAULT NULL, `phone` VARCHAR(50) DEFAULT NULL, `locale` VARCHAR(2) DEFAULT NULL, `sexe` VARCHAR(2) DEFAULT NULL, `avatar` VARCHAR(255) DEFAULT NULL, `about` VARCHAR(255) DEFAULT NULL, `is_verified` TINYINT(1) DEFAULT 0 NOT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(1000) DEFAULT NULL, INDEX IDX_SEARCH_USER (search), UNIQUE INDEX IDX_UNIQ_IDENTIFIER_USERNAME_USER (`username`), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE `core_logs` ADD CONSTRAINT FK_C26A0569F2A24102 FOREIGN KEY (`core_user_id`) REFERENCES `core_users` (`id`) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE `core_role_accesses` ADD CONSTRAINT FK_4042C68CADD6A4FB FOREIGN KEY (`core_role_id`) REFERENCES `core_roles` (`id`)');
        $this->addSql('ALTER TABLE `core_role_accesses` ADD CONSTRAINT FK_4042C68CAA41FA47 FOREIGN KEY (`core_access_id`) REFERENCES `core_accesses` (`id`)');
        $this->addSql('ALTER TABLE `core_user_roles` ADD CONSTRAINT FK_68B0517EF2A24102 FOREIGN KEY (`core_user_id`) REFERENCES `core_users` (`id`)');
        $this->addSql('ALTER TABLE `core_user_roles` ADD CONSTRAINT FK_68B0517EADD6A4FB FOREIGN KEY (`core_role_id`) REFERENCES `core_roles` (`id`)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `core_logs` DROP FOREIGN KEY FK_C26A0569F2A24102');
        $this->addSql('ALTER TABLE `core_role_accesses` DROP FOREIGN KEY FK_4042C68CADD6A4FB');
        $this->addSql('ALTER TABLE `core_role_accesses` DROP FOREIGN KEY FK_4042C68CAA41FA47');
        $this->addSql('ALTER TABLE `core_user_roles` DROP FOREIGN KEY FK_68B0517EF2A24102');
        $this->addSql('ALTER TABLE `core_user_roles` DROP FOREIGN KEY FK_68B0517EADD6A4FB');
        $this->addSql('DROP TABLE `core_accesses`');
        $this->addSql('DROP TABLE `core_apps`');
        $this->addSql('DROP TABLE `core_files`');
        $this->addSql('DROP TABLE `core_logs`');
        $this->addSql('DROP TABLE `core_role_accesses`');
        $this->addSql('DROP TABLE `core_roles`');
        $this->addSql('DROP TABLE `core_user_roles`');
        $this->addSql('DROP TABLE `core_users`');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
