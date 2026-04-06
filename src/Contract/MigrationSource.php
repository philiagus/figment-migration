<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface MigrationSource {

    public function getMigrations(): array;

}
