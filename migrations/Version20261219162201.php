<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261219162201 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Criação das tabelas iniciais do portal jurídico.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE assunto (cod_assunto INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (cod_assunto)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE classe (cod_classe INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(100) NOT NULL, PRIMARY KEY (cod_classe)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE situacao (cod_sit INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(50) NOT NULL, PRIMARY KEY (cod_sit)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE polo (cod_polo INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(50) NOT NULL, PRIMARY KEY (cod_polo)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE tipo_movimento (cod_tipo_mov INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (cod_tipo_mov)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE parte (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(200) NOT NULL, tipo CHAR(2) NOT NULL, cpf_cnpj VARCHAR(20) NOT NULL, advogado CHAR(1) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE processo (id INT AUTO_INCREMENT NOT NULL, numero_processo VARCHAR(30) NOT NULL, data_distribuicao DATE NOT NULL, data_ultima_mov DATETIME DEFAULT NULL, descricao LONGTEXT DEFAULT NULL, cod_classe INT NOT NULL, cod_assunto INT NOT NULL, cod_sit INT NOT NULL, INDEX IDX_16E5B82DE5F9B05A (cod_classe), INDEX IDX_16E5B82D9927FB74 (cod_assunto), INDEX IDX_16E5B82D94AC4932 (cod_sit), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE processo_parte (id INT AUTO_INCREMENT NOT NULL, processo_id INT NOT NULL, parte_id INT NOT NULL, cod_polo INT NOT NULL, INDEX IDX_7523C5C6AAA822D2 (processo_id), INDEX IDX_7523C5C63BF3F87E (parte_id), INDEX IDX_7523C5C6536F2588 (cod_polo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE movimentacao (id INT AUTO_INCREMENT NOT NULL, data_movimentacao DATETIME NOT NULL, descricao LONGTEXT NOT NULL, processo_id INT NOT NULL, cod_tipo_mov INT NOT NULL, INDEX IDX_C1BF366AAAA822D2 (processo_id), INDEX IDX_C1BF366A3CC4AF23 (cod_tipo_mov), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');

        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');

        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82DE5F9B05A FOREIGN KEY (cod_classe) REFERENCES classe (cod_classe)');

        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D9927FB74 FOREIGN KEY (cod_assunto) REFERENCES assunto (cod_assunto)');

        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D94AC4932 FOREIGN KEY (cod_sit) REFERENCES situacao (cod_sit)');

        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C6AAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');

        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C63BF3F87E FOREIGN KEY (parte_id) REFERENCES parte (id)');

        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C6536F2588 FOREIGN KEY (cod_polo) REFERENCES polo (cod_polo)');

        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366AAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id)');

        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366A3CC4AF23 FOREIGN KEY (cod_tipo_mov) REFERENCES tipo_movimento (cod_tipo_mov)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366AAAA822D2');
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366A3CC4AF23');

        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82DE5F9B05A');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D9927FB74');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D94AC4932');

        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C6AAA822D2');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C63BF3F87E');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C6536F2588');

        $this->addSql('DROP TABLE movimentacao');
        $this->addSql('DROP TABLE processo_parte');
        $this->addSql('DROP TABLE processo');
        $this->addSql('DROP TABLE parte');
        $this->addSql('DROP TABLE tipo_movimento');
        $this->addSql('DROP TABLE polo');
        $this->addSql('DROP TABLE situacao');
        $this->addSql('DROP TABLE classe');
        $this->addSql('DROP TABLE assunto');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
