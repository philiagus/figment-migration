<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Container\Contract\PreparedFunction;

class Tasks implements Contract\TaskCollector, Contract\TaskExecutor
{

    /** @var array<array{string, ?PreparedFunction, ?PreparedFunction}> */
    private array $tasks = [];

    public function __construct(
        private readonly Container $container,
        private readonly Contract\Logger $logger
    )
    {
    }

    public function task(string $name, ?\Closure $up = null, ?\Closure $down = null): Contract\TaskCollector
    {
        $arguments = ['logger' => $this->logger];
        $this->tasks[] = [
            $name,
            $up !== null ? $this->container->prepare($up, $arguments) : null,
            $down !== null ? $this->container->prepare($down, $arguments) : null,
        ];

        return $this;
    }

    public function up(): void
    {
        foreach($this->tasks as [$name, $up]) {
            if($up === null) continue;
            $this->logger->log("  -> $name");
            $up();
        }
    }

    public function down(): void
    {
        foreach(array_reverse($this->tasks) as [0 => $name, 2 => $down]) {
            if($down === null) continue;
            $this->logger->log("  -> Undoing '$name'");
            $down();
        }
    }
}
