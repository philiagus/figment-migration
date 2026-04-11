<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Migration;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Contract\Migration;
use Philiagus\Figment\Migration\MigrationClosure;

abstract readonly class BaseMigration implements Contract\Migration {


    final public Contract\MigrationClosure $closure;

    final public string $name;

    final public Contract\Migration\Chronology $chronology;

    private array $predecessors;


    public function __construct(\Closure $migration) {
        $this->closure = new MigrationClosure($migration);
        $attribute = $this->closure->getMigrationAttribute();
        $this->name = $attribute->name;
        $this->chronology = $attribute->chronology;
        $this->predecessors = $this->closure->predecessors;
    }

    #[\Override]
    public function getPredecessors(): array
    {
        return $this->predecessors;
    }

    #[\Override]
    public function hasPredecessors(): bool
    {
        return (bool)$this->predecessors;
    }

    public function isEqual(Migration $persistedMigration): bool
    {
        return $this->getSourceCode() === $persistedMigration->getSourceCode();
    }

}
