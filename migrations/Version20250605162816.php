<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250605162816 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `form_champs` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) DEFAULT NULL, `label` VARCHAR(255) DEFAULT NULL, `type` VARCHAR(255) DEFAULT NULL, `related_to` VARCHAR(255) DEFAULT NULL, options JSON DEFAULT NULL, `is_obligatoire` TINYINT(1) DEFAULT 0 NOT NULL, `numeroOrdre` INT NOT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(1000) DEFAULT NULL, `formulaire` INT DEFAULT NULL, INDEX IDX_B1A8A5107FE66385 (`formulaire`), INDEX IDX_SEARCH_FORMS (search), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `form_liste` (`id` INT AUTO_INCREMENT NOT NULL, `name` VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, `approbateurs` JSON DEFAULT NULL, `validateurs` JSON DEFAULT NULL, `categorie` VARCHAR(255) DEFAULT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(1000) DEFAULT NULL, `projet` INT DEFAULT NULL, INDEX IDX_7FB58E37184F20A9 (`projet`), INDEX IDX_SEARCH_FORMS (search), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `form_valeur_champs` (`id` INT AUTO_INCREMENT NOT NULL, valeur LONGTEXT DEFAULT NULL, `is_delete` TINYINT(1) DEFAULT 0 NOT NULL, `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', `search` VARCHAR(1000) DEFAULT NULL, `formulaire` INT DEFAULT NULL, `champ_forms` INT DEFAULT NULL, INDEX IDX_EB1C107C7FE66385 (`formulaire`), INDEX IDX_EB1C107C53CE23F8 (`champ_forms`), INDEX IDX_SEARCH_FORMS (search), PRIMARY KEY(`id`)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE `form_champs` ADD CONSTRAINT FK_B1A8A5107FE66385 FOREIGN KEY (`formulaire`) REFERENCES `form_liste` (`id`)');
        $this->addSql('ALTER TABLE `form_liste` ADD CONSTRAINT FK_7FB58E37184F20A9 FOREIGN KEY (`projet`) REFERENCES `gl_projet` (`id`)');
        $this->addSql('ALTER TABLE `form_valeur_champs` ADD CONSTRAINT FK_EB1C107C7FE66385 FOREIGN KEY (`formulaire`) REFERENCES `form_liste` (`id`)');
        $this->addSql('ALTER TABLE `form_valeur_champs` ADD CONSTRAINT FK_EB1C107C53CE23F8 FOREIGN KEY (`champ_forms`) REFERENCES `form_champs` (`id`)');
        $this->addSql('DROP INDEX IDX_SEARCH_ETAPE_CREANCE ON etape_creance');
        $this->addSql('CREATE INDEX IDX_SEARCH_ETAPE_CREANCE ON etape_creance (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON ca_creance');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON ca_creance (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON ca_engagement_facture');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON ca_engagement_facture (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_JOURNAL ON ca_journal');
        $this->addSql('CREATE INDEX IDX_SEARCH_JOURNAL ON ca_journal (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_CATEGORIE ON categorie_document');
        $this->addSql('CREATE INDEX IDX_SEARCH_CATEGORIE ON categorie_document (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_BARBILLARD ON com_barbillard');
        $this->addSql('CREATE INDEX IDX_SEARCH_BARBILLARD ON com_barbillard (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_BOITE_IDEE ON com_boite_idee');
        $this->addSql('CREATE INDEX IDX_SEARCH_BOITE_IDEE ON com_boite_idee (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_COURRIER ON com_courier');
        $this->addSql('CREATE INDEX IDX_SEARCH_COURRIER ON com_courier (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_RENDEZ_VOUS ON com_rendez_vous');
        $this->addSql('CREATE INDEX IDX_SEARCH_RENDEZ_VOUS ON com_rendez_vous (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LOG ON core_logs');
        $this->addSql('CREATE INDEX IDX_SEARCH_LOG ON core_logs (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_USER ON core_users');
        $this->addSql('CREATE INDEX IDX_SEARCH_USER ON core_users (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_DEPOUILLEMENT ON dao_depouillemnt');
        $this->addSql('CREATE INDEX IDX_SEARCH_DEPOUILLEMENT ON dao_depouillemnt (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_MARCHE_VALIDE ON dao_marche_valide');
        $this->addSql('CREATE INDEX IDX_SEARCH_MARCHE_VALIDE ON dao_marche_valide (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_DOCUMENT_TYPE ON document_type');
        $this->addSql('CREATE INDEX IDX_SEARCH_DOCUMENT_TYPE ON document_type (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON gl_projet');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON gl_projet (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LISTE_TACHE ON liste_tache');
        $this->addSql('ALTER TABLE liste_tache CHANGE is_all `is_all` TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('CREATE INDEX IDX_SEARCH_LISTE_TACHE ON liste_tache (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ONGLET ON modele_onglet');
        $this->addSql('CREATE INDEX IDX_SEARCH_ONGLET ON modele_onglet (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_MODELE_TACHE ON modele_tache');
        $this->addSql('CREATE INDEX IDX_SEARCH_MODELE_TACHE ON modele_tache (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_COMPTE ON plan_comptable');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMPTE ON plan_comptable (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMME ON programme');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMME ON programme (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_GROUPE ON projet_groupe');
        $this->addSql('CREATE INDEX IDX_SEARCH_GROUPE ON projet_groupe (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_INDICATEUR ON projet_indicateur');
        $this->addSql('CREATE INDEX IDX_SEARCH_INDICATEUR ON projet_indicateur (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LIVRABLE ON projet_livrable');
        $this->addSql('CREATE INDEX IDX_SEARCH_LIVRABLE ON projet_livrable (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PIECE_JOINTE ON projet_piece_jointe');
        $this->addSql('CREATE INDEX IDX_SEARCH_PIECE_JOINTE ON projet_piece_jointe (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ABSCENCE ON rh_abscence');
        $this->addSql('CREATE INDEX IDX_SEARCH_ABSCENCE ON rh_abscence (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_EVALMENSUEL ON rh_eval_mensuel');
        $this->addSql('CREATE INDEX IDX_SEARCH_EVALMENSUEL ON rh_eval_mensuel (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_FERIER ON rh_ferier');
        $this->addSql('CREATE INDEX IDX_SEARCH_FERIER ON rh_ferier (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PERMISSION ON rh_permission');
        $this->addSql('CREATE INDEX IDX_SEARCH_PERMISSION ON rh_permission (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PRESENCE ON rh_presence');
        $this->addSql('CREATE INDEX IDX_SEARCH_PRESENCE ON rh_presence (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMMATION ON rh_programmation_conge');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMMATION ON rh_programmation_conge (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_RECLAMATION ON rh_reclamation');
        $this->addSql('CREATE INDEX IDX_SEARCH_RECLAMATION ON rh_reclamation (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_SANCTION ON rh_sanction');
        $this->addSql('CREATE INDEX IDX_SEARCH_SANCTION ON rh_sanction (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON tache');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON tache (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ACTUALITE ON tache_actualite');
        $this->addSql('CREATE INDEX IDX_SEARCH_ACTUALITE ON tache_actualite (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_COMMENTAIRE ON tache_commentaire');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMMENTAIRE ON tache_commentaire (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON tache_difficulte');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON tache_difficulte (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON type_prestation');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON type_prestation (search)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `form_champs` DROP FOREIGN KEY FK_B1A8A5107FE66385');
        $this->addSql('ALTER TABLE `form_liste` DROP FOREIGN KEY FK_7FB58E37184F20A9');
        $this->addSql('ALTER TABLE `form_valeur_champs` DROP FOREIGN KEY FK_EB1C107C7FE66385');
        $this->addSql('ALTER TABLE `form_valeur_champs` DROP FOREIGN KEY FK_EB1C107C53CE23F8');
        $this->addSql('DROP TABLE `form_champs`');
        $this->addSql('DROP TABLE `form_liste`');
        $this->addSql('DROP TABLE `form_valeur_champs`');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON `ca_creance`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON `ca_creance` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON `ca_engagement_facture`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON `ca_engagement_facture` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_JOURNAL ON `ca_journal`');
        $this->addSql('CREATE INDEX IDX_SEARCH_JOURNAL ON `ca_journal` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_CATEGORIE ON `categorie_document`');
        $this->addSql('CREATE INDEX IDX_SEARCH_CATEGORIE ON `categorie_document` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_BARBILLARD ON `com_barbillard`');
        $this->addSql('CREATE INDEX IDX_SEARCH_BARBILLARD ON `com_barbillard` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_BOITE_IDEE ON `com_boite_idee`');
        $this->addSql('CREATE INDEX IDX_SEARCH_BOITE_IDEE ON `com_boite_idee` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_COURRIER ON `com_courier`');
        $this->addSql('CREATE INDEX IDX_SEARCH_COURRIER ON `com_courier` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_RENDEZ_VOUS ON `com_rendez_vous`');
        $this->addSql('CREATE INDEX IDX_SEARCH_RENDEZ_VOUS ON `com_rendez_vous` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LOG ON `core_logs`');
        $this->addSql('CREATE INDEX IDX_SEARCH_LOG ON `core_logs` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_USER ON `core_users`');
        $this->addSql('CREATE INDEX IDX_SEARCH_USER ON `core_users` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_DEPOUILLEMENT ON `dao_depouillemnt`');
        $this->addSql('CREATE INDEX IDX_SEARCH_DEPOUILLEMENT ON `dao_depouillemnt` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_MARCHE_VALIDE ON `dao_marche_valide`');
        $this->addSql('CREATE INDEX IDX_SEARCH_MARCHE_VALIDE ON `dao_marche_valide` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_DOCUMENT_TYPE ON `document_type`');
        $this->addSql('CREATE INDEX IDX_SEARCH_DOCUMENT_TYPE ON `document_type` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ETAPE_CREANCE ON `ETAPE_CREANCE`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ETAPE_CREANCE ON `ETAPE_CREANCE` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON `gl_projet`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON `gl_projet` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LISTE_TACHE ON `liste_tache`');
        $this->addSql('ALTER TABLE `liste_tache` CHANGE `is_all` is_all TINYINT(1) NOT NULL');
        $this->addSql('CREATE INDEX IDX_SEARCH_LISTE_TACHE ON `liste_tache` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ONGLET ON `modele_onglet`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ONGLET ON `modele_onglet` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_MODELE_TACHE ON `modele_tache`');
        $this->addSql('CREATE INDEX IDX_SEARCH_MODELE_TACHE ON `modele_tache` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_COMPTE ON `plan_comptable`');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMPTE ON `plan_comptable` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMME ON `programme`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMME ON `programme` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_GROUPE ON `projet_groupe`');
        $this->addSql('CREATE INDEX IDX_SEARCH_GROUPE ON `projet_groupe` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_INDICATEUR ON `projet_indicateur`');
        $this->addSql('CREATE INDEX IDX_SEARCH_INDICATEUR ON `projet_indicateur` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LIVRABLE ON `projet_livrable`');
        $this->addSql('CREATE INDEX IDX_SEARCH_LIVRABLE ON `projet_livrable` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PIECE_JOINTE ON `projet_piece_jointe`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PIECE_JOINTE ON `projet_piece_jointe` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ABSCENCE ON `rh_abscence`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ABSCENCE ON `rh_abscence` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_EVALMENSUEL ON `rh_eval_mensuel`');
        $this->addSql('CREATE INDEX IDX_SEARCH_EVALMENSUEL ON `rh_eval_mensuel` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_FERIER ON `rh_ferier`');
        $this->addSql('CREATE INDEX IDX_SEARCH_FERIER ON `rh_ferier` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PERMISSION ON `rh_permission`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PERMISSION ON `rh_permission` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PRESENCE ON `rh_presence`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PRESENCE ON `rh_presence` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMMATION ON `rh_programmation_conge`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMMATION ON `rh_programmation_conge` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_RECLAMATION ON `rh_reclamation`');
        $this->addSql('CREATE INDEX IDX_SEARCH_RECLAMATION ON `rh_reclamation` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_SANCTION ON `rh_sanction`');
        $this->addSql('CREATE INDEX IDX_SEARCH_SANCTION ON `rh_sanction` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON `tache`');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON `tache` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ACTUALITE ON `tache_actualite`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ACTUALITE ON `tache_actualite` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_COMMENTAIRE ON `tache_commentaire`');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMMENTAIRE ON `tache_commentaire` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON `tache_difficulte`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON `tache_difficulte` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON `type_prestation`');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON `type_prestation` (search(768))');
    }
}
