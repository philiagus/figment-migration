<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Exception;

use Philiagus\Figment\Migration\Contract;

class TreeDuplicateNameException extends \LogicException
{

    /**
     * @param string $name
     * @param Contract\Migration $a
     * @param Contract\Migration $b
     */
    public function __construct(string $name, Contract\Migration $a, Contract\Migration $b)
    {
        parent::__construct(
            "Defining a duplicate migration name '$name'," .
            " taken by '{$a->getSourceName()}'" .
            " and '{$b->getSourceName()}'"
        );
    }
}
