<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Persistence;

use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Contract\MigrationClosure;

class PerstistedMigration implements Contract\Migration {

    public function __construct(
        private readonly string $realm,
        private readonly string $name,
        private readonly string $source,
        private readonly \DateTimeImmutable $migratedAt,
    ) {}

    public function getName(): string
    {
        return $this->name;
    }

    public function getRealm(): string
    {
        return $this->realm;
    }

    public function getSourceCode(): string
    {
        return $this->source;
    }

    public function getClosure(): MigrationClosure
    {
        return new \Philiagus\Figment\Migration\MigrationClosure(
            eval($this->source)
        );
    }

    /**
     * @return \DateTimeImmutable
     */
    public function getMigratedAt(): \DateTimeImmutable
    {
        return $this->migratedAt;
    }
}
