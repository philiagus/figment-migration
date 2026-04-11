<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

use Philiagus\Figment\Migration\Enum\MigrationStatus;
use Philiagus\Figment\Migration\MigrationStatusDTO;

interface Persistence extends MigrationProvider {

    public function getStatus(): MigrationStatusDTO;

    public function setStatus(MigrationStatusDTO $status): void;

    public function logAsMigrated(Migration $migration): void;

    public function deleteFromLog(Migration $migration): void;

    public function hasInfrastructure(): bool;

    public function isSafeForInfrastructure(): bool;

    public function createInfrastructure(): void;

}
