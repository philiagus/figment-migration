<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Migration\Contract\TaskExecutor;

readonly class MigrationClosure implements Contract\MigrationClosure {

    private \ReflectionFunction $reflection;
    private array $dependencies;

    public function __construct(
        private \Closure $closure
    ) {
        $this->reflection = new \ReflectionFunction($this->closure);
    }


    public function getDependencies(): array
    {
        return $this->dependencies ??= array_map(
            static fn(\ReflectionAttribute $d) => $d->newInstance()->getDTO(),
            $this->reflection->getAttributes(Depends::class)
        );
    }

    public function invoke(Container $container): TaskExecutor
    {

    }
}
