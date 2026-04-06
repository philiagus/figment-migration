<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Container\Contract\PreparedFunction;
use Philiagus\Figment\Migration\Contract\MigrationLogger;
use Philiagus\Figment\Migration\Enum\MigrationResult;

class Tasks implements Contract\TaskCollector, Contract\TaskExecutor
{

    /** @var array<array{string, ?PreparedFunction, ?PreparedFunction}> */
    private array $tasks = [];

    public function __construct(
        private readonly Container $container,
        private readonly MigrationLogger $logger
    )
    {
    }

    public function task(string $name, ?\Closure $up = null, ?\Closure $down = null): Contract\TaskCollector
    {
        $this->tasks[] = [
            $name,
            $up !== null ? $this->container->prepare($up) : null,
            $down !== null ? $this->container->prepare($up) : null,
        ];

        return $this;
    }

    public function up(): void
    {
        foreach($this->tasks as [$name, $up]) {
            if($up === null) continue;
            $this->logger->logTaskStart($name);
            $up->execute();
        }
    }

    public function down(): void
    {
        foreach(array_reverse($this->tasks) as [$name, 2 => $down]) {
            if($down === null) continue;
            $this->logger->logTaskStart($name);
            $down->execute();
        }
    }
}
