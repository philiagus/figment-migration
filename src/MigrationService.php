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

    public function getSourceTree(): Contract\MigrationTree
    {
        /** @var \Philiagus\Figment\Migration\Contract\Migration[] $sourceMigrations */
        $sourceMigrations = [];
        foreach($this->sources->traverseInstances(Contract\MigrationProvider::class) as $source) {
            foreach($source->getMigrations() as $migration) {
                $sourceMigrations[] = $migration;
            }
        }
        return new MigrationTree(...$sourceMigrations);
    }

    public function getPersistedTree(): Contract\MigrationTree
    {
        /** @var Contract\MigrationProvider $persistetMigrations */
        $persistedMigrations = [];
        foreach($this->persistence->getMigrations() as $migration) {
            $persistedMigrations[] = $migration;
        }
        return new MigrationTree(...$persistedMigrations);
    }

    public function getMigrationPlan(): Contract\MigrationPlan
    {
        return new MigrationPlan($this->getSourceTree(), $this->getPersistedTree());
    }

}
