<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

use Philiagus\Figment\Container\Contract\Container;

interface MigrationClosure {

    public function getDependencies(): array;

    public function invoke(Container $container): TaskExecutor;

}
