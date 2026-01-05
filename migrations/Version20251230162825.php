<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20251230162825 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create users and work_entries tables with necessary fields and constraints';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE users (
                id UUID NOT NULL,
                name VARCHAR(255) NOT NULL,
                email VARCHAR(255) NOT NULL,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL,
                deleted_at TIMESTAMP DEFAULT NULL,
                PRIMARY KEY(id),
                CONSTRAINT uniq_users_email UNIQUE (email)
            )
        ');

        $this->addSql('
            CREATE TABLE work_entries (
                id UUID NOT NULL,
                user_id UUID NOT NULL,
                start_date TIMESTAMP NOT NULL,
                end_date TIMESTAMP DEFAULT NULL,
                created_at TIMESTAMP NOT NULL,
                updated_at TIMESTAMP DEFAULT NULL,
                deleted_at TIMESTAMP DEFAULT NULL,
                PRIMARY KEY(id),
                CONSTRAINT fk_work_entries_user
                    FOREIGN KEY (user_id) REFERENCES users (id)
            )
        ');

        $this->addSql('CREATE INDEX idx_work_entries_user ON work_entries (user_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE work_entries');
        $this->addSql('DROP TABLE users');
    }
}
