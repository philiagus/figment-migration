<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface MigrationProvider {

    public function getMigrations(): array;

    public function getLabel(): string;

}
