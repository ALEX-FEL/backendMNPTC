<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251029140053 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE core_categorie_correspondant (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search TEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_correspondant (id INT AUTO_INCREMENT NOT NULL, id_categorie INT DEFAULT NULL, nom VARCHAR(255) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, telephone VARCHAR(50) DEFAULT NULL, email VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, civilite VARCHAR(255) DEFAULT NULL, matricule VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_6C7893FCC9486A13 (id_categorie), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_permission (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_role (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_role_permission (id INT AUTO_INCREMENT NOT NULL, id_role INT NOT NULL, id_permission INT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_12813ADEDC499668 (id_role), INDEX IDX_12813ADE45C3127D (id_permission), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_service (id INT AUTO_INCREMENT NOT NULL, id_service_parent INT DEFAULT NULL, id_chef_service INT DEFAULT NULL, nom VARCHAR(255) DEFAULT NULL, sigle VARCHAR(100) DEFAULT NULL, email_service VARCHAR(255) DEFAULT NULL, telephone VARCHAR(255) DEFAULT NULL, is_active TINYINT(1) DEFAULT 1 NOT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_F38A2FE13E2FD87F (id_service_parent), INDEX IDX_F38A2FE158FE944 (id_chef_service), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_type_courrier (id INT AUTO_INCREMENT NOT NULL, id_categorie INT DEFAULT NULL, nom VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search TEXT DEFAULT NULL, INDEX IDX_FBAEB109C9486A13 (id_categorie), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE core_users (id INT AUTO_INCREMENT NOT NULL, id_service INT DEFAULT NULL, id_role INT DEFAULT NULL, id_correspondant INT DEFAULT NULL, username VARCHAR(100) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, email VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, first_name VARCHAR(100) DEFAULT NULL, phone VARCHAR(50) DEFAULT NULL, is_first_login TINYINT(1) DEFAULT 1 NOT NULL, is_verified TINYINT(1) DEFAULT 1 NOT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, reset_token VARCHAR(255) DEFAULT NULL, reset_token_expires_at DATETIME DEFAULT NULL, is_active TINYINT(1) DEFAULT 1 NOT NULL, langue TINYINT(1) DEFAULT 0 NOT NULL, INDEX IDX_420284093F0033A2 (id_service), INDEX IDX_42028409DC499668 (id_role), INDEX IDX_420284095AF5A8C6 (id_correspondant), INDEX idx_user_reset_token (reset_token), INDEX idx_user_search (search), UNIQUE INDEX uniq_user_username (username), UNIQUE INDEX uniq_user_email (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cour_courrier (id INT AUTO_INCREMENT NOT NULL, id_provenance INT DEFAULT NULL, id_service_traitant INT DEFAULT NULL, id_createur INT DEFAULT NULL, type_courrier_id INT DEFAULT NULL, numero VARCHAR(255) DEFAULT NULL, reference VARCHAR(255) DEFAULT NULL, objet VARCHAR(255) DEFAULT NULL, commentaire VARCHAR(255) DEFAULT NULL, priorite VARCHAR(100) DEFAULT NULL, is_confidentiel TINYINT(1) DEFAULT 0 NOT NULL, date_arrivee DATETIME DEFAULT NULL, date_enregistrement DATETIME DEFAULT NULL, statut VARCHAR(255) DEFAULT NULL, is_geled TINYINT(1) DEFAULT 0 NOT NULL, document VARCHAR(255) DEFAULT NULL, bordereau_remise VARCHAR(255) DEFAULT NULL, date_remise_effective DATETIME DEFAULT NULL, date_cloture DATETIME DEFAULT NULL, telephone VARCHAR(50) DEFAULT NULL, email VARCHAR(150) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, type_transfert VARCHAR(100) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_ED7F851B248F5D56 (id_provenance), INDEX IDX_ED7F851B7AE723FE (id_service_traitant), INDEX IDX_ED7F851BAA033611 (id_createur), INDEX IDX_ED7F851BC0EDCA56 (type_courrier_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cour_courrier_depart (id INT AUTO_INCREMENT NOT NULL, id_courrier INT DEFAULT NULL, id_signataire INT DEFAULT NULL, id_destinataire INT DEFAULT NULL, date_signature DATETIME DEFAULT NULL, type_courrier VARCHAR(255) DEFAULT NULL, commentaire VARCHAR(255) DEFAULT NULL, numero_reference VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_963EFF2FEE2F903F (id_courrier), INDEX IDX_963EFF2F81AE0B45 (id_signataire), INDEX IDX_963EFF2FDD688AE0 (id_destinataire), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cour_piece_jointe (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) DEFAULT NULL, chemin VARCHAR(255) DEFAULT NULL, type VARCHAR(255) DEFAULT NULL, id_parent INT DEFAULT NULL, type_parent VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cour_reponse (id INT AUTO_INCREMENT NOT NULL, id_courrier INT DEFAULT NULL, id_service_destinataire INT DEFAULT NULL, id_redacteur INT DEFAULT NULL, type_reponse VARCHAR(255) DEFAULT NULL, objet VARCHAR(255) DEFAULT NULL, commentaire_public VARCHAR(255) DEFAULT NULL, date_reponse DATETIME DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_67DC5F35EE2F903F (id_courrier), INDEX IDX_67DC5F352DF57BD3 (id_service_destinataire), INDEX IDX_67DC5F354A3F732 (id_redacteur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE cour_transmission (id INT AUTO_INCREMENT NOT NULL, id_courrier INT DEFAULT NULL, id_service_destinataire INT DEFAULT NULL, id_emetteur INT DEFAULT NULL, structures_copie JSON DEFAULT NULL, date_instruction DATETIME DEFAULT NULL, instruction VARCHAR(255) DEFAULT NULL, delai_traitement INT DEFAULT NULL, type_transfert VARCHAR(255) DEFAULT NULL, accuse_reception TINYINT(1) DEFAULT 0 NOT NULL, statut VARCHAR(255) DEFAULT NULL, is_delete TINYINT(1) DEFAULT 0 NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', search VARCHAR(1000) DEFAULT NULL, INDEX IDX_4A4939F1EE2F903F (id_courrier), INDEX IDX_4A4939F12DF57BD3 (id_service_destinataire), INDEX IDX_4A4939F155FACB43 (id_emetteur), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE core_correspondant ADD CONSTRAINT FK_6C7893FCC9486A13 FOREIGN KEY (id_categorie) REFERENCES core_categorie_correspondant (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_role_permission ADD CONSTRAINT FK_12813ADEDC499668 FOREIGN KEY (id_role) REFERENCES core_role (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE core_role_permission ADD CONSTRAINT FK_12813ADE45C3127D FOREIGN KEY (id_permission) REFERENCES core_permission (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE core_service ADD CONSTRAINT FK_F38A2FE13E2FD87F FOREIGN KEY (id_service_parent) REFERENCES core_service (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_service ADD CONSTRAINT FK_F38A2FE158FE944 FOREIGN KEY (id_chef_service) REFERENCES core_users (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_type_courrier ADD CONSTRAINT FK_FBAEB109C9486A13 FOREIGN KEY (id_categorie) REFERENCES core_categorie_correspondant (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_users ADD CONSTRAINT FK_420284093F0033A2 FOREIGN KEY (id_service) REFERENCES core_service (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_users ADD CONSTRAINT FK_42028409DC499668 FOREIGN KEY (id_role) REFERENCES core_role (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE core_users ADD CONSTRAINT FK_420284095AF5A8C6 FOREIGN KEY (id_correspondant) REFERENCES core_correspondant (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_courrier ADD CONSTRAINT FK_ED7F851B248F5D56 FOREIGN KEY (id_provenance) REFERENCES core_correspondant (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_courrier ADD CONSTRAINT FK_ED7F851B7AE723FE FOREIGN KEY (id_service_traitant) REFERENCES core_service (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_courrier ADD CONSTRAINT FK_ED7F851BAA033611 FOREIGN KEY (id_createur) REFERENCES core_users (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_courrier ADD CONSTRAINT FK_ED7F851BC0EDCA56 FOREIGN KEY (type_courrier_id) REFERENCES core_type_courrier (id)');
        $this->addSql('ALTER TABLE cour_courrier_depart ADD CONSTRAINT FK_963EFF2FEE2F903F FOREIGN KEY (id_courrier) REFERENCES cour_courrier (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE cour_courrier_depart ADD CONSTRAINT FK_963EFF2F81AE0B45 FOREIGN KEY (id_signataire) REFERENCES core_users (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_courrier_depart ADD CONSTRAINT FK_963EFF2FDD688AE0 FOREIGN KEY (id_destinataire) REFERENCES core_correspondant (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_reponse ADD CONSTRAINT FK_67DC5F35EE2F903F FOREIGN KEY (id_courrier) REFERENCES cour_courrier (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE cour_reponse ADD CONSTRAINT FK_67DC5F352DF57BD3 FOREIGN KEY (id_service_destinataire) REFERENCES core_service (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_reponse ADD CONSTRAINT FK_67DC5F354A3F732 FOREIGN KEY (id_redacteur) REFERENCES core_users (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_transmission ADD CONSTRAINT FK_4A4939F1EE2F903F FOREIGN KEY (id_courrier) REFERENCES cour_courrier (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE cour_transmission ADD CONSTRAINT FK_4A4939F12DF57BD3 FOREIGN KEY (id_service_destinataire) REFERENCES core_service (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE cour_transmission ADD CONSTRAINT FK_4A4939F155FACB43 FOREIGN KEY (id_emetteur) REFERENCES core_users (id) ON DELETE SET NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE core_correspondant DROP FOREIGN KEY FK_6C7893FCC9486A13');
        $this->addSql('ALTER TABLE core_role_permission DROP FOREIGN KEY FK_12813ADEDC499668');
        $this->addSql('ALTER TABLE core_role_permission DROP FOREIGN KEY FK_12813ADE45C3127D');
        $this->addSql('ALTER TABLE core_service DROP FOREIGN KEY FK_F38A2FE13E2FD87F');
        $this->addSql('ALTER TABLE core_service DROP FOREIGN KEY FK_F38A2FE158FE944');
        $this->addSql('ALTER TABLE core_type_courrier DROP FOREIGN KEY FK_FBAEB109C9486A13');
        $this->addSql('ALTER TABLE core_users DROP FOREIGN KEY FK_420284093F0033A2');
        $this->addSql('ALTER TABLE core_users DROP FOREIGN KEY FK_42028409DC499668');
        $this->addSql('ALTER TABLE core_users DROP FOREIGN KEY FK_420284095AF5A8C6');
        $this->addSql('ALTER TABLE cour_courrier DROP FOREIGN KEY FK_ED7F851B248F5D56');
        $this->addSql('ALTER TABLE cour_courrier DROP FOREIGN KEY FK_ED7F851B7AE723FE');
        $this->addSql('ALTER TABLE cour_courrier DROP FOREIGN KEY FK_ED7F851BAA033611');
        $this->addSql('ALTER TABLE cour_courrier DROP FOREIGN KEY FK_ED7F851BC0EDCA56');
        $this->addSql('ALTER TABLE cour_courrier_depart DROP FOREIGN KEY FK_963EFF2FEE2F903F');
        $this->addSql('ALTER TABLE cour_courrier_depart DROP FOREIGN KEY FK_963EFF2F81AE0B45');
        $this->addSql('ALTER TABLE cour_courrier_depart DROP FOREIGN KEY FK_963EFF2FDD688AE0');
        $this->addSql('ALTER TABLE cour_reponse DROP FOREIGN KEY FK_67DC5F35EE2F903F');
        $this->addSql('ALTER TABLE cour_reponse DROP FOREIGN KEY FK_67DC5F352DF57BD3');
        $this->addSql('ALTER TABLE cour_reponse DROP FOREIGN KEY FK_67DC5F354A3F732');
        $this->addSql('ALTER TABLE cour_transmission DROP FOREIGN KEY FK_4A4939F1EE2F903F');
        $this->addSql('ALTER TABLE cour_transmission DROP FOREIGN KEY FK_4A4939F12DF57BD3');
        $this->addSql('ALTER TABLE cour_transmission DROP FOREIGN KEY FK_4A4939F155FACB43');
        $this->addSql('DROP TABLE core_categorie_correspondant');
        $this->addSql('DROP TABLE core_correspondant');
        $this->addSql('DROP TABLE core_permission');
        $this->addSql('DROP TABLE core_role');
        $this->addSql('DROP TABLE core_role_permission');
        $this->addSql('DROP TABLE core_service');
        $this->addSql('DROP TABLE core_type_courrier');
        $this->addSql('DROP TABLE core_users');
        $this->addSql('DROP TABLE cour_courrier');
        $this->addSql('DROP TABLE cour_courrier_depart');
        $this->addSql('DROP TABLE cour_piece_jointe');
        $this->addSql('DROP TABLE cour_reponse');
        $this->addSql('DROP TABLE cour_transmission');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
