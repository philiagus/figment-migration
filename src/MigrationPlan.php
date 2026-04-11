<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Migration\Enum\Direction;

class MigrationPlan implements Contract\MigrationPlan
{
    private array $upMigrations = [];
    private array $downMigrations = [];

    /**
     * @param Contract\MigrationTree $sourceTree
     * @param Contract\MigrationTree $persistedTree
     */
    public function __construct(
        private readonly Contract\MigrationTree $sourceTree,
        private readonly Contract\MigrationTree $persistedTree
    )
    {
        foreach($this->sourceTree->all() as $sourceMigration) {
            if(!$this->persistedTree->has($sourceMigration->name)) {
                $this->recursiveUp($sourceMigration);
            }
        }

        foreach ($this->persistedTree->all() as $persistedMigration) {
            if (!$this->sourceTree->has($persistedMigration->name)) {
                $this->recursiveDown($persistedMigration);
                continue;
            }
            $sourceMigration = $this->sourceTree->get($persistedMigration->name);
            if (!$sourceMigration->isEqual($persistedMigration)) {
                $this->recursiveDown($persistedMigration);
                $this->recursiveUp($sourceMigration);
            }
        }
    }

    private function recursiveDown(Contract\Migration $migration): void
    {
        $name = $migration->name;
        if (isset($this->downMigrations[$name])) return;
        $this->downMigrations[$name] = $migration;
        foreach ($this->persistedTree->getMigrationsDependingOn($migration) as $dependant) {
            $this->recursiveDown($dependant);
        }
    }

    private function recursiveUp(Contract\Migration $migration): void
    {
        $name = $migration->name;
        if (isset($this->upMigrations[$name])) return;
        $this->upMigrations[$name] = $migration;
        foreach ($this->sourceTree->getMigrationsDependingOn($migration) as $dependant) {
            $this->recursiveUp($dependant);
        }
    }

    public function getExecutionSequence(): array
    {
        $downs = $this->downMigrations;
        $ups = $this->upMigrations;
        usort($downs, static fn(Contract\Migration $a, Contract\Migration $b) => $b->chronology->compare($a->chronology));
        usort($ups, static fn(Contract\Migration $a, Contract\Migration $b) => $a->chronology->compare($b->chronology));
        $result = [];
        foreach($downs as $down) $result[] = [Direction::DOWN, $down];
        foreach($ups as $up) $result[] = [Direction::UP, $up];
        return $result;
    }
}
