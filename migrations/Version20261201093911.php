<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201093911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE tbl_anwser (id INT AUTO_INCREMENT NOT NULL, text LONGTEXT NOT NULL, is_right TINYINT NOT NULL, question_id INT DEFAULT NULL, INDEX IDX_DF101C111E27F6BF (question_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_blacklist (id INT AUTO_INCREMENT NOT NULL, pseudo VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_credit (id INT AUTO_INCREMENT NOT NULL, auteur VARCHAR(100) NOT NULL, lien_source VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_image (id INT AUTO_INCREMENT NOT NULL, path VARCHAR(255) NOT NULL, credit_id INT NOT NULL, INDEX IDX_6B594E40CE062FF9 (credit_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE image_question (image_id INT NOT NULL, question_id INT NOT NULL, INDEX IDX_3907C7E63DA5256D (image_id), INDEX IDX_3907C7E61E27F6BF (question_id), PRIMARY KEY (image_id, question_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_question (id INT AUTO_INCREMENT NOT NULL, text LONGTEXT NOT NULL, explication LONGTEXT DEFAULT NULL, theme_id INT NOT NULL, INDEX IDX_E1C4AF6359027487 (theme_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_selected_answer (id INT AUTO_INCREMENT NOT NULL, selected_answer_x_time INT DEFAULT NULL, statistic_id INT DEFAULT NULL, answer_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_F85BB2ECAA334807 (answer_id), INDEX IDX_F85BB2EC53B6268F (statistic_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_slide (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, position INT NOT NULL, slide_show_id INT DEFAULT NULL, INDEX IDX_DC8BA47D1D87D6D (slide_show_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE slide_image (slide_id INT NOT NULL, image_id INT NOT NULL, INDEX IDX_44B4D27CDD5AFB87 (slide_id), INDEX IDX_44B4D27C3DA5256D (image_id), PRIMARY KEY (slide_id, image_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_slideshow (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, theme_id INT DEFAULT NULL, INDEX IDX_22388B8359027487 (theme_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE slide_show_image (slide_show_id INT NOT NULL, image_id INT NOT NULL, INDEX IDX_8EAE5A171D87D6D (slide_show_id), INDEX IDX_8EAE5A173DA5256D (image_id), PRIMARY KEY (slide_show_id, image_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_statistic (id INT AUTO_INCREMENT NOT NULL, t_moyen NUMERIC(10, 2) DEFAULT NULL, t_min NUMERIC(10, 2) DEFAULT NULL, t_max NUMERIC(10, 2) DEFAULT NULL, question_asked_x_time_ INT DEFAULT NULL, question_id INT NOT NULL, UNIQUE INDEX UNIQ_2113290F1E27F6BF (question_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tbl_theme (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, is_verified TINYINT NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE tbl_anwser ADD CONSTRAINT FK_DF101C111E27F6BF FOREIGN KEY (question_id) REFERENCES tbl_question (id)');
        $this->addSql('ALTER TABLE tbl_image ADD CONSTRAINT FK_6B594E40CE062FF9 FOREIGN KEY (credit_id) REFERENCES tbl_credit (id)');
        $this->addSql('ALTER TABLE image_question ADD CONSTRAINT FK_3907C7E63DA5256D FOREIGN KEY (image_id) REFERENCES tbl_image (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE image_question ADD CONSTRAINT FK_3907C7E61E27F6BF FOREIGN KEY (question_id) REFERENCES tbl_question (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tbl_question ADD CONSTRAINT FK_E1C4AF6359027487 FOREIGN KEY (theme_id) REFERENCES tbl_theme (id)');
        $this->addSql('ALTER TABLE tbl_selected_answer ADD CONSTRAINT FK_F85BB2EC53B6268F FOREIGN KEY (statistic_id) REFERENCES tbl_statistic (id)');
        $this->addSql('ALTER TABLE tbl_selected_answer ADD CONSTRAINT FK_F85BB2ECAA334807 FOREIGN KEY (answer_id) REFERENCES tbl_anwser (id)');
        $this->addSql('ALTER TABLE tbl_slide ADD CONSTRAINT FK_DC8BA47D1D87D6D FOREIGN KEY (slide_show_id) REFERENCES tbl_slideshow (id)');
        $this->addSql('ALTER TABLE slide_image ADD CONSTRAINT FK_44B4D27CDD5AFB87 FOREIGN KEY (slide_id) REFERENCES tbl_slide (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE slide_image ADD CONSTRAINT FK_44B4D27C3DA5256D FOREIGN KEY (image_id) REFERENCES tbl_image (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tbl_slideshow ADD CONSTRAINT FK_22388B8359027487 FOREIGN KEY (theme_id) REFERENCES tbl_theme (id)');
        $this->addSql('ALTER TABLE slide_show_image ADD CONSTRAINT FK_8EAE5A171D87D6D FOREIGN KEY (slide_show_id) REFERENCES tbl_slideshow (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE slide_show_image ADD CONSTRAINT FK_8EAE5A173DA5256D FOREIGN KEY (image_id) REFERENCES tbl_image (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tbl_statistic ADD CONSTRAINT FK_2113290F1E27F6BF FOREIGN KEY (question_id) REFERENCES tbl_question (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tbl_anwser DROP FOREIGN KEY FK_DF101C111E27F6BF');
        $this->addSql('ALTER TABLE tbl_image DROP FOREIGN KEY FK_6B594E40CE062FF9');
        $this->addSql('ALTER TABLE image_question DROP FOREIGN KEY FK_3907C7E63DA5256D');
        $this->addSql('ALTER TABLE image_question DROP FOREIGN KEY FK_3907C7E61E27F6BF');
        $this->addSql('ALTER TABLE tbl_question DROP FOREIGN KEY FK_E1C4AF6359027487');
        $this->addSql('ALTER TABLE tbl_selected_answer DROP FOREIGN KEY FK_F85BB2EC53B6268F');
        $this->addSql('ALTER TABLE tbl_selected_answer DROP FOREIGN KEY FK_F85BB2ECAA334807');
        $this->addSql('ALTER TABLE tbl_slide DROP FOREIGN KEY FK_DC8BA47D1D87D6D');
        $this->addSql('ALTER TABLE slide_image DROP FOREIGN KEY FK_44B4D27CDD5AFB87');
        $this->addSql('ALTER TABLE slide_image DROP FOREIGN KEY FK_44B4D27C3DA5256D');
        $this->addSql('ALTER TABLE tbl_slideshow DROP FOREIGN KEY FK_22388B8359027487');
        $this->addSql('ALTER TABLE slide_show_image DROP FOREIGN KEY FK_8EAE5A171D87D6D');
        $this->addSql('ALTER TABLE slide_show_image DROP FOREIGN KEY FK_8EAE5A173DA5256D');
        $this->addSql('ALTER TABLE tbl_statistic DROP FOREIGN KEY FK_2113290F1E27F6BF');
        $this->addSql('DROP TABLE tbl_anwser');
        $this->addSql('DROP TABLE tbl_blacklist');
        $this->addSql('DROP TABLE tbl_credit');
        $this->addSql('DROP TABLE tbl_image');
        $this->addSql('DROP TABLE image_question');
        $this->addSql('DROP TABLE tbl_question');
        $this->addSql('DROP TABLE tbl_selected_answer');
        $this->addSql('DROP TABLE tbl_slide');
        $this->addSql('DROP TABLE slide_image');
        $this->addSql('DROP TABLE tbl_slideshow');
        $this->addSql('DROP TABLE slide_show_image');
        $this->addSql('DROP TABLE tbl_statistic');
        $this->addSql('DROP TABLE tbl_theme');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
