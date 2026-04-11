<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Cli\MigrationExecute;


use Philiagus\Figment\Cli\Contract\Stream\OutStream;
use Philiagus\Figment\Migration\Contract;
readonly class Logger implements Contract\Logger
{

    public function __construct(private OutStream $outStream)
    {
    }

    public function log(string $message): void
    {
        $this->outStream->println($message);
    }
}
