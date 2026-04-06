<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Migration\Enum\MigrationStatus;

readonly class MigrationStatusDTO {

    public function __construct(
        public MigrationStatus $status,
        public ?string $error = null,
        public \DateTimeImmutable $updatedAt = new \DateTimeImmutable(),
    ) {
    }

}
