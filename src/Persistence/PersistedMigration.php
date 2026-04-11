<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Persistence;

use Philiagus\Figment\Migration\Migration\BaseMigration;

readonly class PersistedMigration extends BaseMigration
{

    public function __construct(
        private string $source,
        private \DateTimeImmutable $migratedAt,
    )
    {
        $evaluationCode = preg_replace('~^<\?(php)?~', '', $this->source);
        parent::__construct(eval($evaluationCode));
    }

    #[\Override]
    public function getSourceCode(): string
    {
        return $this->source;
    }

    #[\Override]
    public function getMigratedAt(): \DateTimeImmutable
    {
        return $this->migratedAt;
    }

    #[\Override]
    public function getSourceName(): string
    {
        return 'persisted migration';
    }
}
