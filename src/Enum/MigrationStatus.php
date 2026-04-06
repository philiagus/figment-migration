<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Enum;

use Philiagus\PDOStatementBuilder\PDOStatementBuilderParameter;

enum MigrationStatus implements PDOStatementBuilderParameter {

    case IDLE;
    case RUNNING;
    case ERROR;

    public function toPDOStatementValue(?int &$type = null)
    {
        $type = \PDO::PARAM_STR;
        return $this->name;
    }

    public static function fromPDOStatementValue(string $value): self
    {
        foreach(self::cases() as $case) {
            if($case->name === $value) {
                return $case;
            }
        }

        throw new \OutOfBoundsException("'$value' is not a valid migration status");
    }
}
