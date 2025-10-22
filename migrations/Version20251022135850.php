<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251022135850 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE book DROP FOREIGN KEY FK_CBE5A331F675F31B');
        $this->addSql('DROP TABLE book');
        $this->addSql('ALTER TABLE author CHANGE username name VARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE departement ADD faculte_id INT DEFAULT NULL, ADD facul_id INT DEFAULT NULL, CHANGE mot mot VARCHAR(255) NOT NULL, CHANGE home home VARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B6372C3434F FOREIGN KEY (faculte_id) REFERENCES faculte (id)');
        $this->addSql('ALTER TABLE departement ADD CONSTRAINT FK_C1765B639C577D6 FOREIGN KEY (facul_id) REFERENCES faculte (id)');
        $this->addSql('CREATE INDEX IDX_C1765B6372C3434F ON departement (faculte_id)');
        $this->addSql('CREATE INDEX IDX_C1765B639C577D6 ON departement (facul_id)');
        $this->addSql('ALTER TABLE faculte CHANGE nom nom VARCHAR(50) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE book (id INT AUTO_INCREMENT NOT NULL, author_id INT DEFAULT NULL, title VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL COLLATE `utf8mb4_unicode_ci`, publicationdate DATE NOT NULL, enabled TINYINT(1) NOT NULL, INDEX IDX_CBE5A331F675F31B (author_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE book ADD CONSTRAINT FK_CBE5A331F675F31B FOREIGN KEY (author_id) REFERENCES author (id)');
        $this->addSql('ALTER TABLE author CHANGE name username VARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B6372C3434F');
        $this->addSql('ALTER TABLE departement DROP FOREIGN KEY FK_C1765B639C577D6');
        $this->addSql('DROP INDEX IDX_C1765B6372C3434F ON departement');
        $this->addSql('DROP INDEX IDX_C1765B639C577D6 ON departement');
        $this->addSql('ALTER TABLE departement DROP faculte_id, DROP facul_id, CHANGE mot mot VARCHAR(55) NOT NULL, CHANGE home home VARCHAR(55) NOT NULL');
        $this->addSql('ALTER TABLE faculte CHANGE nom nom VARCHAR(55) NOT NULL');
    }
}
