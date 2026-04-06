<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Source\DirectorySource;

use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\MigrationClosure;

readonly class Migration implements Contract\Migration
{

    private string $name;

    private Contract\MigrationClosure $closure;

    /**
     * @param string $realm
     * @param string $fullPath
     */
    public function __construct(
        private string $realm,
        private string $fullPath
    )
    {
        $this->name = basename($this->fullPath, '.php');
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRealm(): string
    {
        return $this->realm;
    }

    public function getSourceCode(): string
    {
        return file_get_contents($this->fullPath);
    }

    public function getClosure(): Contract\MigrationClosure
    {
        return $this->closure ??= new MigrationClosure(require $this->fullPath);
    }

    public function getMigratedAt(): null
    {
        return null;
    }
}
