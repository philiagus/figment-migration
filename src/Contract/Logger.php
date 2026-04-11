<?php
declare(strict_types=1);


namespace Philiagus\Figment\Migration\Contract;

interface Logger {

    public function log(string $message): void;

}
