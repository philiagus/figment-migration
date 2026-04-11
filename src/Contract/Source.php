<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface Source extends MigrationProvider
{
    public bool $isWritable {get;}

    public function createMigration(string $name): void;
}
