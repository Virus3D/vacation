<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Platforms\MySQLPlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261210011756 extends AbstractMigration
{
    /**
     * @inheritDoc
     */
    public function getDescription(): string
    {
        return 'MySQL';
    }// end getDescription()

    /**
     * @inheritDoc
     */
    public function up(Schema $schema): void
    {
        $platform = $this->connection->getDatabasePlatform();

        if (!$platform instanceof MySQLPlatform) {
            return;
        }

        $this->addSql(
            'CREATE TABLE employee (
                id INT AUTO_INCREMENT NOT NULL,
                full_name VARCHAR(255) NOT NULL,
                hire_date DATE NOT NULL,
                termination_date DATE DEFAULT NULL,
                base_vacation_days INT NOT NULL,
                additional_vacation_days INT NOT NULL,
                max_seniority_additional_days INT DEFAULT 10 NOT NULL,
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'CREATE TABLE non_accrual_period (
                id INT AUTO_INCREMENT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                type VARCHAR(50) NOT NULL,
                comment VARCHAR(255) DEFAULT NULL,
                employee_id INT NOT NULL,
                INDEX IDX_C9FAE8358C03F15C (employee_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'CREATE TABLE vacation (
                id INT AUTO_INCREMENT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                created_at DATETIME NOT NULL,
                employee_id INT NOT NULL,
                INDEX IDX_E3DADF758C03F15C (employee_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'CREATE TABLE vacation_detail (
                id INT AUTO_INCREMENT NOT NULL,
                work_year_start DATE NOT NULL,
                work_year_end DATE NOT NULL,
                days_used INT NOT NULL,
                vacation_type VARCHAR(20) NOT NULL,
                vacation_id INT NOT NULL,
                INDEX IDX_8D82404854DD8D72 (vacation_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'CREATE TABLE vacation_entitlement (
                id INT AUTO_INCREMENT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE DEFAULT NULL,
                days INT NOT NULL,
                employee_id INT NOT NULL,
                INDEX IDX_CF3F7AE88C03F15C (employee_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'CREATE TABLE vacation_plan (
                id INT AUTO_INCREMENT NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                status VARCHAR(20) NOT NULL,
                created_at DATETIME NOT NULL,
                employee_id INT NOT NULL,
                INDEX IDX_3A37FDDF8C03F15C (employee_id),
                PRIMARY KEY (id)
            ) DEFAULT CHARACTER SET utf8mb4'
        );
        $this->addSql(
            'ALTER TABLE non_accrual_period ADD CONSTRAINT FK_C9FAE8358C03F15C
                FOREIGN KEY (employee_id) REFERENCES employee (id)'
        );
        $this->addSql(
            'ALTER TABLE vacation ADD CONSTRAINT FK_E3DADF758C03F15C
                FOREIGN KEY (employee_id) REFERENCES employee (id)'
        );
        $this->addSql(
            'ALTER TABLE vacation_detail ADD CONSTRAINT FK_8D82404854DD8D72
                FOREIGN KEY (vacation_id) REFERENCES vacation (id)'
        );
        $this->addSql(
            'ALTER TABLE vacation_entitlement ADD CONSTRAINT FK_CF3F7AE88C03F15C
                FOREIGN KEY (employee_id) REFERENCES employee (id)'
        );
        $this->addSql(
            'ALTER TABLE vacation_plan ADD CONSTRAINT FK_3A37FDDF8C03F15C
                FOREIGN KEY (employee_id) REFERENCES employee (id)'
        );
    }// end up()

    /**
     * @inheritDoc
     */
    public function down(Schema $schema): void
    {
        $platform = $this->connection->getDatabasePlatform();

        if (!$platform instanceof MySQLPlatform) {
            return;
        }

        $this->addSql('ALTER TABLE non_accrual_period DROP FOREIGN KEY FK_C9FAE8358C03F15C');
        $this->addSql('ALTER TABLE vacation DROP FOREIGN KEY FK_E3DADF758C03F15C');
        $this->addSql('ALTER TABLE vacation_detail DROP FOREIGN KEY FK_8D82404854DD8D72');
        $this->addSql('ALTER TABLE vacation_entitlement DROP FOREIGN KEY FK_CF3F7AE88C03F15C');
        $this->addSql('ALTER TABLE vacation_plan DROP FOREIGN KEY FK_3A37FDDF8C03F15C');
        $this->addSql('DROP TABLE employee');
        $this->addSql('DROP TABLE non_accrual_period');
        $this->addSql('DROP TABLE vacation');
        $this->addSql('DROP TABLE vacation_detail');
        $this->addSql('DROP TABLE vacation_entitlement');
        $this->addSql('DROP TABLE vacation_plan');
    }// end down()
}// end class
