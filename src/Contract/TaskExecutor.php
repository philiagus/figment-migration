<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Migration\Enum\MigrationResult;

interface TaskExecutor {

    public function up(): void;
    public function down(): void;

}
