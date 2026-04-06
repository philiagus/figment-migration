<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface TaskCollector
{
    public function task(string $name, ?\Closure $up = null, ?\Closure $down = null): self;

}
