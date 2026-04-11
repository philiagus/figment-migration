<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract;

use Philiagus\Figment\Migration\Enum\Direction;

interface MigrationPlan
{

    /** @return array{0: Direction, 1: Migration}[] */
    public function getExecutionSequence(): array;

}
