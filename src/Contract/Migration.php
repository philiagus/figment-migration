<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

interface Migration {

    public function getName(): string;

    public function getRealm(): string;

    public function getSourceCode(): string;

    public function getClosure(): MigrationClosure;

    public function getMigratedAt(): null|\DateTimeImmutable;
}
