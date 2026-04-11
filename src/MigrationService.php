<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Attribute\Inject;
use Philiagus\Figment\Container\Contract\InstanceList;
use Philiagus\Figment\Migration\Contract;

readonly class MigrationService
{

    public function __construct(
        #[Inject('figment.migration.sources')] private InstanceList             $sources,
        #[Inject('figment.migration.persistence')] private Contract\Persistence $persistence
    )
    {
    }

    public function getMigrationTree(): Contract\MigrationPlan
    {
        /** @var \Philiagus\Figment\Migration\Contract\Migration[] $sourceMigrations */
        $sourceMigrations = [];
        /** @var Contract\MigrationSource $persistetMigrations */
        $persistedMigrations = [];
        foreach($this->sources->traverseInstances(Contract\MigrationSource::class) as $source) {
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
