<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207223359 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE agent (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(20) DEFAULT NULL, UNIQUE INDEX UNIQ_268B9C9DE7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE client (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, email VARCHAR(180) NOT NULL, phone VARCHAR(20) DEFAULT NULL, birth_date DATE DEFAULT NULL, UNIQUE INDEX UNIQ_C7440455E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insurance_case (id INT AUTO_INCREMENT NOT NULL, case_date DATE NOT NULL, description VARCHAR(255) NOT NULL, claim_amount NUMERIC(12, 2) NOT NULL, payout_amount NUMERIC(12, 2) DEFAULT NULL, status VARCHAR(20) NOT NULL, policy_id INT NOT NULL, INDEX IDX_A629D6AD2D29E3C6 (policy_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE policy (id INT AUTO_INCREMENT NOT NULL, policy_number VARCHAR(50) NOT NULL, start_date DATE NOT NULL, end_date DATE NOT NULL, premium NUMERIC(10, 2) NOT NULL, coverage_amount NUMERIC(12, 2) NOT NULL, status VARCHAR(20) NOT NULL, client_id INT NOT NULL, agent_id INT DEFAULT NULL, policy_type_id INT NOT NULL, UNIQUE INDEX UNIQ_F07D0516BC44F249 (policy_number), INDEX IDX_F07D051619EB6921 (client_id), INDEX IDX_F07D05163414710B (agent_id), INDEX IDX_F07D0516A66034A7 (policy_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE policy_type (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, description VARCHAR(255) DEFAULT NULL, base_price NUMERIC(10, 2) NOT NULL, UNIQUE INDEX UNIQ_4110AF9C5E237E06 (name), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE insurance_case ADD CONSTRAINT FK_A629D6AD2D29E3C6 FOREIGN KEY (policy_id) REFERENCES policy (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE policy ADD CONSTRAINT FK_F07D051619EB6921 FOREIGN KEY (client_id) REFERENCES client (id)');
        $this->addSql('ALTER TABLE policy ADD CONSTRAINT FK_F07D05163414710B FOREIGN KEY (agent_id) REFERENCES agent (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE policy ADD CONSTRAINT FK_F07D0516A66034A7 FOREIGN KEY (policy_type_id) REFERENCES policy_type (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE insurance_case DROP FOREIGN KEY FK_A629D6AD2D29E3C6');
        $this->addSql('ALTER TABLE policy DROP FOREIGN KEY FK_F07D051619EB6921');
        $this->addSql('ALTER TABLE policy DROP FOREIGN KEY FK_F07D05163414710B');
        $this->addSql('ALTER TABLE policy DROP FOREIGN KEY FK_F07D0516A66034A7');
        $this->addSql('DROP TABLE agent');
        $this->addSql('DROP TABLE client');
        $this->addSql('DROP TABLE insurance_case');
        $this->addSql('DROP TABLE policy');
        $this->addSql('DROP TABLE policy_type');
    }
}
