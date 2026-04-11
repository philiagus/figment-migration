<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Migration\Contract\Logger;
use Philiagus\Figment\Migration\Contract\TaskExecutor;

readonly class MigrationClosure implements Contract\MigrationClosure {

    private \ReflectionFunction $reflection;

    /** @var string[] */
    public array $predecessors;
    public Migration $migrationAttribute;

    public function __construct(private \Closure $closure) {
        $this->reflection = new \ReflectionFunction($this->closure);
        $migrationAttributes = $this->reflection->getAttributes(Migration::class);
        if(empty($migrationAttributes)) {
            throw new \LogicException("Closure is not marked as migration - Migration Attribute missing");
        }
        /** @var Migration $migrationAttribute */
        $migrationAttribute = $migrationAttributes[0]->newInstance();
        $this->migrationAttribute = $migrationAttribute;

        $this->predecessors = array_map(
            /** @param \ReflectionAttribute<Depends> $d */
            static fn(\ReflectionAttribute $d) => $d->newInstance()->name,
            $this->reflection->getAttributes(Depends::class)
        );
    }

    public function getMigrationAttribute(): Migration
    {
        return $this->migrationAttribute;
    }

    public function getExecutor(Container $container, Logger $logger): TaskExecutor
    {
        $tasks = new Tasks($container, $logger);
        $container->invoke($this->closure, ['tasks' => $tasks]);
        return $tasks;
    }
}
