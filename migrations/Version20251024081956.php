<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251024081956 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE admin ADD first_name VARCHAR(255) NOT NULL, ADD last_name VARCHAR(255) NOT NULL');
        $this->addSql('INSERT INTO admin (username, roles, password , first_name , last_name) VALUES (\'admin\', \'["ROLE_ADMIN"]\', \'$2y$13$l91yZUUifLGjosYo32N8W.C0JciYIXAJ0PjZh/MZ3W6.hC5awHiRu\', \'Loïs\', \'MARTEEL\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE admin DROP first_name, DROP last_name');
    }
}
