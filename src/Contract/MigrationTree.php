<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface MigrationTree {

    /** @return Migration[] */
    public function getRootMigrations(): array;

    /** @return Migration[] */
    public function getMigrationsDependingOn(Migration $migration): array;

    public function has(string $name): bool;

    /** @return Migration[] */
    public function all(): array;

    public function get(string $name): Migration;


}
