<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

readonly class MigrationTree implements Contract\MigrationTree
{


    /** @var array<string, Contract\Migration> */
    private array $migrations;

    /** @var array<string, array<string, string>> */
    private array $predecessorToDependants;

    /** @var Contract\Migration[] */
    private array $rootMigrations;

    public function __construct(Contract\Migration ...$migrations)
    {
        $this->populateProperties($migrations);
        $this->assertPredecessors();
    }

    /**
     * @param Contract\Migration[] $migrations
     */
    private function populateProperties(array $migrations)
    {
        $nameToMigration = [];
        $parentToChildren = [];
        $rootMigrations = [];
        foreach ($migrations as $migration) {
            $name = $migration->name;
            if (isset($this->migrations[$name]))
                throw new Exception\TreeDuplicateNameException($name, $migration, $this->migrations[$name]);
            $nameToMigration[$name] = $migration;
            foreach ($migration->getPredecessors() as $predecessor) {
                $parentToChildren[$predecessor][$migration->name] = $migration->name;
            }
            if (!$migration->hasPredecessors()) {
                $rootMigrations[] = $migration;
            }
        }
        $this->migrations = $nameToMigration;
        $this->predecessorToDependants = $parentToChildren;
        usort(
            $rootMigrations,
            static fn(Contract\Migration $a, Contract\Migration $b): int => $a->chronology->compare($b->chronology)
        );
        $this->rootMigrations = $rootMigrations;
    }

    /**
     * Asserts that every dependant has and is chronologically after its parent
     *
     * @return void
     */
    private function assertPredecessors(): void
    {
        foreach ($this->predecessorToDependants as $predecessorName => $dependantNames) {
            $predecessor = $this->migrations[$predecessorName] ?? null;
            if (!$predecessor) {
                throw new Exception\TreeDependencyException($predecessorName, $dependantNames);
            }
            foreach ($dependantNames as $dependantName) {
                $dependant = $this->migrations[$dependantName];
                if (!$predecessor->chronology->isBefore($dependant->chronology)) {
                    throw new Exception\TreeDependencySequenceException($predecessor, $dependant);
                }
            }
        }
    }


    public function getRootMigrations(): array
    {
        return $this->rootMigrations;
    }

    public function getMigrationsDependingOn(Contract\Migration $migration): array
    {
        return array_map(
            fn(string $name) => $this->migrations[$name],
            $this->predecessorToDependants[$migration->name] ?? []
        );
    }

    public function has(string $name): bool
    {
        return isset($this->migrations[$name]);
    }

    public function get(string $name): Contract\Migration
    {
        return $this->migrations[$name] ?? throw new \OutOfBoundsException(
            "Migration '$name' does not exist in MigrationTree"
        );
    }

    public function all(): array
    {
        return array_values($this->migrations);
    }
}
