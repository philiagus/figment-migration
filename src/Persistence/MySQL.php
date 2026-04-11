<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Persistence;

use Philiagus\Figment\Container\Attribute\Inject;
use Philiagus\Figment\DBH\Contract\DatabaseHandler;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Contract\Migration;
use Philiagus\Figment\Migration\Enum\MigrationStatus;
use Philiagus\Figment\Migration\MigrationStatusDTO;
use Philiagus\PDOStatementBuilder\Builder;

class MySQL implements Contract\Persistence
{

    public function __construct(
        #[Inject('figment.migration.mysql-dbh')] private DatabaseHandler $dbh
    )
    {
    }

    public function getMigrations(): array
    {
        return $this->dbh
            ->query("SELECT `content`, `migrated_at` FROM `_figment_migration_log`")
            ->allCallback(
                fn(string $content, int $migrated_at) => new PersistedMigration(
                    $content,
                    \DateTimeImmutable::createFromTimestamp($migrated_at)
                )
            );
    }

    public function getStatus(): MigrationStatusDTO
    {
        $row = $this->dbh->query("SELECT * FROM `_figment_migration_status`")->fetchRow();
        return new MigrationStatusDTO(
            MigrationStatus::fromPDOStatementValue($row['status']),
            $row['error'],
            \DateTimeImmutable::createFromFormat('U', (string)$row['updated_at'])
        );
    }

    public function setStatus(MigrationStatusDTO $status): void
    {
        $this->dbh->execute(Builder::simple("
            UPDATE `_figment_migration_status`
            SET `status` = :status,
                `error` = :error,
                `updated_at` = :at
            WHERE `id` = :id
            ",
            [
                ':id' => 'status',
                ':status' => $status->status,
                ':error' => $status->error,
                ':at' => $status->updatedAt->getTimestamp()
            ]
        ));
    }

    public function logAsMigrated(Migration $migration): void
    {
        $this->dbh->execute(Builder::simple("
            INSERT INTO `_figment_migration_log`
                (`name`, `content`, `migrated_at`)
            VALUES (:name, :content, :at)
            ",
            [
                ':name' => $migration->name,
                ':content' => $migration->getSourceCode(),
                ':at' => time()
            ]
        ));
    }

    public function deleteFromLog(Migration $migration): void
    {
        $affectedRows = $this->dbh->execute(Builder::simple(
            "DELETE FROM `_figment_migration_log` WHERE `name` = :name",
            [':name' => $migration->name]
        ))->numberOfAffectedRows;

        if ($affectedRows === 0) {
            throw new \RuntimeException(
                "Could not remove migration {$migration->name} from the log"
            );
        }
    }

    public function hasInfrastructure(): bool
    {
        return $this->dbh->query("SHOW TABLES LIKE '_figment_migration_log'")->allRows() &&
            $this->dbh->query("SHOW TABLES LIKE '_figment_migration_status'")->allRows() &&
            $this->dbh->query("SELECT count(*) FROM `_figment_migration_status`")->fetchColumn() == 1;
    }

    public function isSafeForInfrastructure(): bool
    {
        return $this->dbh->query("SHOW TABLES")->fetchColumn() === false;
    }

    public function createInfrastructure(): void
    {
        $this->dbh->execute("
            CREATE TABLE `_figment_migration_status` (
                `id` SET('status') NOT NULL PRIMARY KEY,
                `status` varchar(255) NOT NULL COLLATE `ascii_bin`,
                `error` LONGBLOB NULL,
                `updated_at` BIGINT UNSIGNED NOT NULL
            )
        ");

        $this->dbh->execute("
            CREATE TABLE `_figment_migration_log` (
                `name` varbinary(255) NOT NULL,
                `content` LONGBLOB NOT NULL,
                `migrated_at` BIGINT UNSIGNED NOT NULL,
                PRIMARY KEY (`name`)
            );
        ");

        $this->dbh->execute(
            Builder::simple(
                "
                    INSERT INTO `_figment_migration_status` (`id`, `status`, `error`, `updated_at`)
                    VALUES (:id, :status, :error, :at)
                ",
                [
                    ':id' => 'status',
                    ':status' => MigrationStatus::IDLE,
                    ':error' => null,
                    ':at' => time()
                ]
            )
        );
    }

    public function getLabel(): string
    {
        return 'MySQL Persistence';
    }
}
