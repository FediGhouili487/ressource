<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260204215104 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, date_creation DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('DROP TABLE activité');
        $this->addSql('DROP TABLE commentaire');
        $this->addSql('DROP TABLE dossierpatient');
        $this->addSql('DROP TABLE objectif');
        $this->addSql('DROP TABLE rendez_vous');
        $this->addSql('DROP TABLE reservation');
        $this->addSql('DROP TABLE suivi_mentale');
        $this->addSql('DROP TABLE sujet');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP INDEX fkk ON ressource');
        $this->addSql('ALTER TABLE ressource MODIFY id_resource INT NOT NULL');
        $this->addSql('ALTER TABLE ressource ADD description LONGTEXT NOT NULL, DROP id_resource, DROP description_res, DROP categorie, CHANGE titre titre VARCHAR(255) NOT NULL, CHANGE type type VARCHAR(255) NOT NULL, CHANGE image image VARCHAR(255) DEFAULT NULL, CHANGE nb_vues nb_vues INT DEFAULT NULL, CHANGE id id INT AUTO_INCREMENT NOT NULL, CHANGE date_pub date_publication DATETIME NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE activité (id_activité INT AUTO_INCREMENT NOT NULL, titre VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, date_debut DATE NOT NULL, date_fin DATE NOT NULL, Description TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, id INT DEFAULT NULL, INDEX etrangè (id), PRIMARY KEY (id_activité)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE commentaire (id_commentaire INT AUTO_INCREMENT NOT NULL, contenu TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, date_commentaire DATE NOT NULL, id INT DEFAULT NULL, id_sujet INT DEFAULT NULL, INDEX etrangè (id), INDEX etrange (id_sujet), PRIMARY KEY (id_commentaire)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE dossierpatient (id_dossier INT AUTO_INCREMENT NOT NULL, date_creation DATE NOT NULL, notes_generales TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, niveau_risque ENUM(\'faible\', \'moyen\', \'élevé\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, id INT DEFAULT NULL, INDEX etrangè (id), PRIMARY KEY (id_dossier)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE objectif (id_objectif INT AUTO_INCREMENT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, description TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, titre VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, date_creation DATE NOT NULL, progression INT NOT NULL, statut_objectif ENUM(\'en cours\', \'atteint\', \'annule\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, id INT DEFAULT NULL, id_activité INT DEFAULT NULL, id_suivi INT DEFAULT NULL, INDEX etrangée (id_suivi), INDEX etrangè (id), INDEX etrangee (id_activité), PRIMARY KEY (id_objectif)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE rendez_vous (id_rdv INT AUTO_INCREMENT NOT NULL, date DATE NOT NULL, heure_debut TIME NOT NULL, heure_fin TIME NOT NULL, type_rdv ENUM(\'en ligne\', \'présentiel\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, statut ENUM(\'libre\', \'en attente\', \'confirmé\', \'annulé\', \'terminé\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, lien_meet VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, lieu VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, id INT DEFAULT NULL, INDEX etrangè (id), PRIMARY KEY (id_rdv)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE reservation (id_reservation INT AUTO_INCREMENT NOT NULL, date_reservation DATE NOT NULL, id INT DEFAULT NULL, id_activité INT DEFAULT NULL, INDEX etrangè (id), INDEX fk (id_activité), PRIMARY KEY (id_reservation)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE suivi_mentale (id_suivi INT AUTO_INCREMENT NOT NULL, score_mentale INT NOT NULL, taux_de_stress INT NOT NULL, taux_de_stress_globale INT NOT NULL, date_de_suivi DATE NOT NULL, qualité_du_sommeil INT NOT NULL, journal_emotionnelle TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, energie_mentale INT NOT NULL, id INT DEFAULT NULL, INDEX etrangè (id), PRIMARY KEY (id_suivi)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE sujet (id_sujet INT AUTO_INCREMENT NOT NULL, titre VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, contenu TEXT CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, date_creation DATE NOT NULL, id INT DEFAULT NULL, INDEX etrangè (id), PRIMARY KEY (id_sujet)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, prenom VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, mot de passe VARCHAR(180) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, role ENUM(\'etudiant\', \'psychologue\', \'admin\') CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, age INT NOT NULL, email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_general_ci`, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_general_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('ALTER TABLE ressource MODIFY id INT NOT NULL');
        $this->addSql('ALTER TABLE ressource ADD id_resource INT AUTO_INCREMENT NOT NULL, ADD description_res INT NOT NULL, ADD categorie VARCHAR(255) NOT NULL, DROP description, CHANGE id id INT NOT NULL, CHANGE titre titre VARCHAR(50) NOT NULL, CHANGE type type ENUM(\'article\', \'video\', \'podcast\', \'guide\') NOT NULL, CHANGE image image VARCHAR(255) NOT NULL, CHANGE nb_vues nb_vues INT NOT NULL, CHANGE date_publication date_pub DATETIME NOT NULL, DROP PRIMARY KEY, ADD PRIMARY KEY (id_resource)');
        $this->addSql('CREATE INDEX fkk ON ressource (id)');
    }
}
