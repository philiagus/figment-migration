<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

#[\Attribute(\Attribute::TARGET_FUNCTION | \Attribute::IS_REPEATABLE)]
readonly class Depends
{

    private array $targets;

    public function __construct(
        string ...$targets
    )
    {
    }

    public function getDTO(): DependencyDTO
    {
        return new DependencyDTO($this->realm, $this->name);
    }

    public function getTargets(string $defaultRealm): array
    {
        
    }

}
