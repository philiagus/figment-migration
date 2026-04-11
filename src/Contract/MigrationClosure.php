<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

use Philiagus\Figment\Container\Contract\Container;

interface MigrationClosure {

    /** @var string[] */
    public array $predecessors {get;}

    public function getExecutor(Container $container, Logger $logger): TaskExecutor;

}
