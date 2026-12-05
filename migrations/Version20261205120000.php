<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261205120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add owner to advertisement';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE advertisement ADD owner_id INT NOT NULL');
        $this->addSql('ALTER TABLE advertisement ADD CONSTRAINT FK_C95F6AEE7E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE');
        $this->addSql('CREATE INDEX IDX_C95F6AEE7E3C61F9 ON advertisement (owner_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE advertisement DROP CONSTRAINT FK_C95F6AEE7E3C61F9');
        $this->addSql('DROP INDEX IDX_C95F6AEE7E3C61F9');
        $this->addSql('ALTER TABLE advertisement DROP owner_id');
    }
}
