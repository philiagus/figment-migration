<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Exception;

class TreeDependencyException extends \LogicException
{

    /**
     * @param string $predecessor
     * @param string[] $dependants
     */
    public function __construct(string $predecessor, array $dependants)
    {
        parent::__construct(
            "Non-existing migration '$predecessor' is defined" .
            " as predecessor of " . implode(' / ', $dependants)
        );
    }
}
