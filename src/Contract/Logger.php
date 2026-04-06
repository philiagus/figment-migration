<?php
declare(strict_types=1);


namespace Philiagus\Figment\Migration\Contract;

interface MigrationLogger {

    public function logTaskStart(string $taskName): void;

    public function logTaskResult(mixed $result): void;

}
