<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Source\DirectorySource;

use Philiagus\Figment\Migration\Migration\BaseMigration;

readonly class Migration extends BaseMigration
{

    public function __construct(private string $fullPath)
    {
        parent::__construct(require $this->fullPath);
    }

    #[\Override]
    public function getSourceCode(): string
    {
        return file_get_contents($this->fullPath);
    }

    #[\Override]
    public function getMigratedAt(): null
    {
        return null;
    }

    #[\Override]
    public function getSourceName(): string
    {
        return 'file ' . $this->fullPath;
    }
}
