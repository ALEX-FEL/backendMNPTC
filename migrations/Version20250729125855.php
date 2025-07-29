<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250729125855 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE `notification` (id INT AUTO_INCREMENT NOT NULL, tache_id INT DEFAULT NULL, user_id INT NOT NULL, projet_id INT DEFAULT NULL, actualite_id INT DEFAULT NULL, type VARCHAR(50) NOT NULL, message VARCHAR(500) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', is_read TINYINT(1) NOT NULL, INDEX IDX_BF5476CAD2235D39 (tache_id), INDEX IDX_BF5476CAA76ED395 (user_id), INDEX IDX_BF5476CAC18272 (projet_id), INDEX IDX_BF5476CAA2843073 (actualite_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE `notification` ADD CONSTRAINT FK_BF5476CAD2235D39 FOREIGN KEY (tache_id) REFERENCES `tache` (id)');
        $this->addSql('ALTER TABLE `notification` ADD CONSTRAINT FK_BF5476CAA76ED395 FOREIGN KEY (user_id) REFERENCES `core_users` (id)');
        $this->addSql('ALTER TABLE `notification` ADD CONSTRAINT FK_BF5476CAC18272 FOREIGN KEY (projet_id) REFERENCES `gl_projet` (id)');
        $this->addSql('ALTER TABLE `notification` ADD CONSTRAINT FK_BF5476CAA2843073 FOREIGN KEY (actualite_id) REFERENCES `tache_actualite` (id)');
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
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON form_champs');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON form_champs (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON form_liste');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON form_liste (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON form_valeur_champs');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON form_valeur_champs (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON gl_projet');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON gl_projet (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LISTE_TACHE ON liste_tache');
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
        $this->addSql('ALTER TABLE tache ADD `parent_tache` INT DEFAULT NULL');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075A24DFFEC FOREIGN KEY (`parent_tache`) REFERENCES `tache` (`id`)');
        $this->addSql('CREATE INDEX IDX_93872075A24DFFEC ON tache (`parent_tache`)');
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
        $this->addSql('ALTER TABLE `notification` DROP FOREIGN KEY FK_BF5476CAD2235D39');
        $this->addSql('ALTER TABLE `notification` DROP FOREIGN KEY FK_BF5476CAA76ED395');
        $this->addSql('ALTER TABLE `notification` DROP FOREIGN KEY FK_BF5476CAC18272');
        $this->addSql('ALTER TABLE `notification` DROP FOREIGN KEY FK_BF5476CAA2843073');
        $this->addSql('DROP TABLE `notification`');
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
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON `form_champs`');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON `form_champs` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON `form_liste`');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON `form_liste` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_FORMS ON `form_valeur_champs`');
        $this->addSql('CREATE INDEX IDX_SEARCH_FORMS ON `form_valeur_champs` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON `gl_projet`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON `gl_projet` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LISTE_TACHE ON `liste_tache`');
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
        $this->addSql('ALTER TABLE `tache` DROP FOREIGN KEY FK_93872075A24DFFEC');
        $this->addSql('DROP INDEX IDX_93872075A24DFFEC ON `tache`');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON `tache`');
        $this->addSql('ALTER TABLE `tache` DROP `parent_tache`');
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
