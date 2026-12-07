<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207230455 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE beneficiary (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, relationship VARCHAR(50) NOT NULL, share_percent NUMERIC(5, 2) NOT NULL, policy_id INT NOT NULL, INDEX IDX_7ABF446A2D29E3C6 (policy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE branch (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, city VARCHAR(100) NOT NULL, address VARCHAR(255) NOT NULL, phone VARCHAR(20) DEFAULT NULL, UNIQUE INDEX UNIQ_BB861B1F5E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE case_document (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, document_type VARCHAR(30) NOT NULL, file_url VARCHAR(500) NOT NULL, uploaded_at DATE NOT NULL, insurance_case_id INT NOT NULL, INDEX IDX_4F14F00B2231F150 (insurance_case_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insured_object (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(20) NOT NULL, description VARCHAR(255) NOT NULL, identifier VARCHAR(100) DEFAULT NULL, estimated_value NUMERIC(12, 2) NOT NULL, policy_id INT NOT NULL, INDEX IDX_A79FDEEB2D29E3C6 (policy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE payment (id INT AUTO_INCREMENT NOT NULL, amount NUMERIC(10, 2) NOT NULL, payment_date DATE NOT NULL, method VARCHAR(20) NOT NULL, status VARCHAR(20) NOT NULL, policy_id INT NOT NULL, INDEX IDX_6D28840D2D29E3C6 (policy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE beneficiary ADD CONSTRAINT FK_7ABF446A2D29E3C6 FOREIGN KEY (policy_id) REFERENCES policy (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE case_document ADD CONSTRAINT FK_4F14F00B2231F150 FOREIGN KEY (insurance_case_id) REFERENCES insurance_case (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE insured_object ADD CONSTRAINT FK_A79FDEEB2D29E3C6 FOREIGN KEY (policy_id) REFERENCES policy (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE payment ADD CONSTRAINT FK_6D28840D2D29E3C6 FOREIGN KEY (policy_id) REFERENCES policy (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE agent ADD branch_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE agent ADD CONSTRAINT FK_268B9C9DDCD6CC49 FOREIGN KEY (branch_id) REFERENCES branch (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_268B9C9DDCD6CC49 ON agent (branch_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE beneficiary DROP FOREIGN KEY FK_7ABF446A2D29E3C6');
        $this->addSql('ALTER TABLE case_document DROP FOREIGN KEY FK_4F14F00B2231F150');
        $this->addSql('ALTER TABLE insured_object DROP FOREIGN KEY FK_A79FDEEB2D29E3C6');
        $this->addSql('ALTER TABLE payment DROP FOREIGN KEY FK_6D28840D2D29E3C6');
        $this->addSql('DROP TABLE beneficiary');
        $this->addSql('DROP TABLE branch');
        $this->addSql('DROP TABLE case_document');
        $this->addSql('DROP TABLE insured_object');
        $this->addSql('DROP TABLE payment');
        $this->addSql('ALTER TABLE agent DROP FOREIGN KEY FK_268B9C9DDCD6CC49');
        $this->addSql('DROP INDEX IDX_268B9C9DDCD6CC49 ON agent');
        $this->addSql('ALTER TABLE agent DROP branch_id');
    }
}
