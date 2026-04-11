<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface Migration {

    public MigrationClosure $closure {get;}
    public string $name {get;}

    public Migration\Chronology $chronology {get;}

    public function getSourceCode(): string;

    public function getMigratedAt(): null|\DateTimeImmutable;

    public function getSourceName(): string;

    public function getPredecessors(): array;

    public function hasPredecessors(): bool;

    public function isEqual(Migration $persistedMigration): bool;
}
