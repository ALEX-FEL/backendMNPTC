<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250212133158 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_SEARCH_ETAPE_CREANCE ON etape_creance');
        $this->addSql('CREATE INDEX IDX_SEARCH_ETAPE_CREANCE ON etape_creance (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON ca_creance');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON ca_creance (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON ca_engagement_facture');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON ca_engagement_facture (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_JOURNAL ON ca_journal');
        $this->addSql('CREATE INDEX IDX_SEARCH_JOURNAL ON ca_journal (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LOG ON core_logs');
        $this->addSql('CREATE INDEX IDX_SEARCH_LOG ON core_logs (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_USER ON core_users');
        $this->addSql('CREATE INDEX IDX_SEARCH_USER ON core_users (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON gl_projet');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON gl_projet (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_COMPTE ON plan_comptable');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMPTE ON plan_comptable (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMME ON programme');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMME ON programme (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_INDICATEUR ON projet_indicateur');
        $this->addSql('CREATE INDEX IDX_SEARCH_INDICATEUR ON projet_indicateur (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_LIVRABLE ON projet_livrable');
        $this->addSql('CREATE INDEX IDX_SEARCH_LIVRABLE ON projet_livrable (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_PIECE_JOINTE ON projet_piece_jointe');
        $this->addSql('CREATE INDEX IDX_SEARCH_PIECE_JOINTE ON projet_piece_jointe (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON tache');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON tache (search)');
        $this->addSql('DROP INDEX IDX_SEARCH_ACTUALITE ON tache_actualite');
        $this->addSql('ALTER TABLE tache_actualite ADD `typeOperation` VARCHAR(300) NOT NULL, ADD `auteur` INT NOT NULL');
        $this->addSql('ALTER TABLE tache_actualite ADD CONSTRAINT FK_C410C97C1CC3558 FOREIGN KEY (`auteur`) REFERENCES `core_users` (`id`)');
        $this->addSql('CREATE INDEX IDX_C410C97C1CC3558 ON tache_actualite (`auteur`)');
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
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON `ca_creance`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON `ca_creance` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ENGANGEMENT ON `ca_engagement_facture`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ENGANGEMENT ON `ca_engagement_facture` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_JOURNAL ON `ca_journal`');
        $this->addSql('CREATE INDEX IDX_SEARCH_JOURNAL ON `ca_journal` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LOG ON `core_logs`');
        $this->addSql('CREATE INDEX IDX_SEARCH_LOG ON `core_logs` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_USER ON `core_users`');
        $this->addSql('CREATE INDEX IDX_SEARCH_USER ON `core_users` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_ETAPE_CREANCE ON `ETAPE_CREANCE`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ETAPE_CREANCE ON `ETAPE_CREANCE` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON `gl_projet`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON `gl_projet` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_COMPTE ON `plan_comptable`');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMPTE ON `plan_comptable` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROGRAMME ON `programme`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROGRAMME ON `programme` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_INDICATEUR ON `projet_indicateur`');
        $this->addSql('CREATE INDEX IDX_SEARCH_INDICATEUR ON `projet_indicateur` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_LIVRABLE ON `projet_livrable`');
        $this->addSql('CREATE INDEX IDX_SEARCH_LIVRABLE ON `projet_livrable` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PIECE_JOINTE ON `projet_piece_jointe`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PIECE_JOINTE ON `projet_piece_jointe` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON `tache`');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON `tache` (search(768))');
        $this->addSql('ALTER TABLE `tache_actualite` DROP FOREIGN KEY FK_C410C97C1CC3558');
        $this->addSql('DROP INDEX IDX_C410C97C1CC3558 ON `tache_actualite`');
        $this->addSql('DROP INDEX IDX_SEARCH_ACTUALITE ON `tache_actualite`');
        $this->addSql('ALTER TABLE `tache_actualite` DROP `typeOperation`, DROP `auteur`');
        $this->addSql('CREATE INDEX IDX_SEARCH_ACTUALITE ON `tache_actualite` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_COMMENTAIRE ON `tache_commentaire`');
        $this->addSql('CREATE INDEX IDX_SEARCH_COMMENTAIRE ON `tache_commentaire` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_PROJET ON `tache_difficulte`');
        $this->addSql('CREATE INDEX IDX_SEARCH_PROJET ON `tache_difficulte` (search(768))');
        $this->addSql('DROP INDEX IDX_SEARCH_TACHE ON `type_prestation`');
        $this->addSql('CREATE INDEX IDX_SEARCH_TACHE ON `type_prestation` (search(768))');
    }
}
