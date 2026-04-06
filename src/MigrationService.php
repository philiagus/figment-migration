<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Attribute\Instance;
use Philiagus\Figment\Container\Contract\InstanceList;
use Philiagus\Figment\Migration\Contract\MigrationSource;

class MigrationService
{

    public function __construct(
        #[Instance('figment.migration.sources')] private InstanceList $sources,
        #[Instance('figment.migration.persistence')] private Contract\Persistence $persistence
    )
    {
    }

    public function getMigrationTree(): Contract\MigrationPlan
    {
        /** @var MigrationSource $sourceMigrations */
        $sourceMigrations = [];
        /** @var MigrationSource $persistetMigrations */
        $persistedMigrations = [];
        foreach($this->sources->traverseInstances(MigrationSource::class) as $source) {
            foreach($source->getMigrations() as $migration) {
                $sourceMigrations[] = $migration;
            }
        }


        foreach($this->persistence->getMigrations() as $migration) {
            $persistedMigrations[] = $migration;
        }

        return new MigrationPlan($sourceMigrations, $persistedMigrations);
    }

}
