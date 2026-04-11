<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Exception;

use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Migration;

class TreeDependencySequenceException extends \LogicException
{

    /**
     * @param Contract\Migration $predecessor
     * @param Contract\Migration $dependant
     */
    public function __construct(Contract\Migration $predecessor, Contract\Migration $dependant)
    {
        parent::__construct(
            "Migration {$dependant->name}" .
            " ({$dependant->chronology->source}" .
            " [UTC: {$dependant->chronology->formatUTC()}])" .
            " is chronologically before its predecessor" .
            " {$predecessor->name}" .
            " ({$predecessor->chronology->source}" .
            " [UTC: {$predecessor->chronology->formatUTC()}])"
        );
    }
}
