<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261208093359 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tbl_anwser ADD selected_answer_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE tbl_anwser ADD CONSTRAINT FK_DF101C11F24C5BEC FOREIGN KEY (selected_answer_id) REFERENCES tbl_selected_answer (id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_DF101C11F24C5BEC ON tbl_anwser (selected_answer_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tbl_anwser DROP FOREIGN KEY FK_DF101C11F24C5BEC');
        $this->addSql('DROP INDEX UNIQ_DF101C11F24C5BEC ON tbl_anwser');
        $this->addSql('ALTER TABLE tbl_anwser DROP selected_answer_id');
    }
}
