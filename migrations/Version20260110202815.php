<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260110202815 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE conversation (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, is_group TINYINT NOT NULL, last_message_at DATETIME DEFAULT NULL, pinned TINYINT DEFAULT 0 NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE conversation_participants (conversation_id INT NOT NULL, utilisateur_id INT NOT NULL, INDEX IDX_21821ED39AC0396 (conversation_id), INDEX IDX_21821ED3FB88E14F (utilisateur_id), PRIMARY KEY (conversation_id, utilisateur_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE evenement (id INT AUTO_INCREMENT NOT NULL, desc_ev VARCHAR(150) NOT NULL, adr_ev VARCHAR(60) NOT NULL, ville_ev VARCHAR(60) NOT NULL, cp_ev VARCHAR(5) NOT NULL, date_ev DATE NOT NULL, famille_id INT NOT NULL, INDEX IDX_B26681E97A77B84 (famille_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hobby (id INT AUTO_INCREMENT NOT NULL, nom_hobby VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hobby_etudiant (hobby_id INT NOT NULL, etudiant_id INT NOT NULL, INDEX IDX_3886E7A2322B2123 (hobby_id), INDEX IDX_3886E7A2DDEAB1A3 (etudiant_id), PRIMARY KEY (hobby_id, etudiant_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE langue (id INT AUTO_INCREMENT NOT NULL, nom_langue VARCHAR(25) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE langue_parlee (id INT AUTO_INCREMENT NOT NULL, niveau_lang VARCHAR(2) NOT NULL, etudiant_id INT NOT NULL, langue_id INT NOT NULL, INDEX IDX_E4281536DDEAB1A3 (etudiant_id), INDEX IDX_E42815362AADBACD (langue_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE message (id INT AUTO_INCREMENT NOT NULL, contenu VARCHAR(1000) NOT NULL, date_envoi DATETIME NOT NULL, is_read TINYINT DEFAULT 0 NOT NULL, read_at DATETIME DEFAULT NULL, author_id INT NOT NULL, conversation_id INT NOT NULL, INDEX IDX_B6BD307FF675F31B (author_id), INDEX IDX_B6BD307F9AC0396 (conversation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pays (id INT AUTO_INCREMENT NOT NULL, nom_pays VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sejour (id INT AUTO_INCREMENT NOT NULL, date_arr DATE NOT NULL, date_dep DATE DEFAULT NULL, etud_international_id INT NOT NULL, INDEX IDX_96F52028364451AC (etud_international_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE sortie (id INT AUTO_INCREMENT NOT NULL, desc_sortie VARCHAR(150) NOT NULL, adr_sortie VARCHAR(60) NOT NULL, ville_sortie VARCHAR(60) NOT NULL, cp_sortie VARCHAR(5) NOT NULL, date_sortie DATE NOT NULL, etudiant_id INT NOT NULL, INDEX IDX_3C3FD3F2DDEAB1A3 (etudiant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, roles JSON NOT NULL, login VARCHAR(15) NOT NULL, password VARCHAR(256) NOT NULL, email VARCHAR(100) NOT NULL, date_creation DATE NOT NULL, avatar VARCHAR(255) DEFAULT NULL, discriminator VARCHAR(255) NOT NULL, nom_etud VARCHAR(30) DEFAULT NULL, pnom_etud VARCHAR(30) DEFAULT NULL, sexe VARCHAR(1) DEFAULT NULL, date_nais DATE DEFAULT NULL, formation VARCHAR(4) DEFAULT NULL, desc_etud VARCHAR(150) DEFAULT NULL, etud_superviseur_id INT DEFAULT NULL, nom_famille VARCHAR(30) DEFAULT NULL, pays_id INT DEFAULT NULL, famille_id INT DEFAULT NULL, INDEX IDX_1D1C63B38CB5A0CF (etud_superviseur_id), INDEX IDX_1D1C63B3A6E44244 (pays_id), INDEX IDX_1D1C63B397A77B84 (famille_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE conversation_participants ADD CONSTRAINT FK_21821ED39AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE conversation_participants ADD CONSTRAINT FK_21821ED3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681E97A77B84 FOREIGN KEY (famille_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE hobby_etudiant ADD CONSTRAINT FK_3886E7A2322B2123 FOREIGN KEY (hobby_id) REFERENCES hobby (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hobby_etudiant ADD CONSTRAINT FK_3886E7A2DDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE langue_parlee ADD CONSTRAINT FK_E4281536DDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE langue_parlee ADD CONSTRAINT FK_E42815362AADBACD FOREIGN KEY (langue_id) REFERENCES langue (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FF675F31B FOREIGN KEY (author_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F9AC0396 FOREIGN KEY (conversation_id) REFERENCES conversation (id)');
        $this->addSql('ALTER TABLE sejour ADD CONSTRAINT FK_96F52028364451AC FOREIGN KEY (etud_international_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE sortie ADD CONSTRAINT FK_3C3FD3F2DDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B38CB5A0CF FOREIGN KEY (etud_superviseur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B3A6E44244 FOREIGN KEY (pays_id) REFERENCES pays (id)');
        $this->addSql('ALTER TABLE utilisateur ADD CONSTRAINT FK_1D1C63B397A77B84 FOREIGN KEY (famille_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE conversation_participants DROP FOREIGN KEY FK_21821ED39AC0396');
        $this->addSql('ALTER TABLE conversation_participants DROP FOREIGN KEY FK_21821ED3FB88E14F');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681E97A77B84');
        $this->addSql('ALTER TABLE hobby_etudiant DROP FOREIGN KEY FK_3886E7A2322B2123');
        $this->addSql('ALTER TABLE hobby_etudiant DROP FOREIGN KEY FK_3886E7A2DDEAB1A3');
        $this->addSql('ALTER TABLE langue_parlee DROP FOREIGN KEY FK_E4281536DDEAB1A3');
        $this->addSql('ALTER TABLE langue_parlee DROP FOREIGN KEY FK_E42815362AADBACD');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FF675F31B');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F9AC0396');
        $this->addSql('ALTER TABLE sejour DROP FOREIGN KEY FK_96F52028364451AC');
        $this->addSql('ALTER TABLE sortie DROP FOREIGN KEY FK_3C3FD3F2DDEAB1A3');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B38CB5A0CF');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B3A6E44244');
        $this->addSql('ALTER TABLE utilisateur DROP FOREIGN KEY FK_1D1C63B397A77B84');
        $this->addSql('DROP TABLE conversation');
        $this->addSql('DROP TABLE conversation_participants');
        $this->addSql('DROP TABLE evenement');
        $this->addSql('DROP TABLE hobby');
        $this->addSql('DROP TABLE hobby_etudiant');
        $this->addSql('DROP TABLE langue');
        $this->addSql('DROP TABLE langue_parlee');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE pays');
        $this->addSql('DROP TABLE sejour');
        $this->addSql('DROP TABLE sortie');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
