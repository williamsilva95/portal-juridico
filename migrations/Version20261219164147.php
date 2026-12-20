<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261219164147 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajusta os tipos dos campos da tabela de partes.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE parte MODIFY tipo CHAR(2) NOT NULL');
        $this->addSql('ALTER TABLE parte MODIFY advogado CHAR(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE parte MODIFY tipo VARCHAR(2) NOT NULL');
        $this->addSql('ALTER TABLE parte MODIFY advogado VARCHAR(1) NOT NULL');
    }
}

