<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Migration\Contract;

class MigrationPlan implements Contract\MigrationPlan
{
    private array $upMigrations = [];
    private array $downMigrations = [];

    /**
     * @param Contract\Migration[] $sourceMigrations
     * @param Contract\Migration[] $persistedMigrations
     */
    public function __construct(
        array $sourceMigrations,
        array $persistedMigrations
    )
    {
        //TODO generate migration tree
    }
}
