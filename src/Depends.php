<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

#[\Attribute(\Attribute::TARGET_FUNCTION | \Attribute::IS_REPEATABLE)]
readonly class Depends
{

    public function __construct(public string $name)
    {
    }
}
