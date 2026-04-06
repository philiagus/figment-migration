<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

readonly class DependencyDTO
{

    public function __construct(
        public string $realm,
        public string $name
    )
    {
    }
}
