<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Source;

use Philiagus\Figment\Container\Attribute\Context;
use Philiagus\Figment\Container\Contract\Builder\ConstructorBuilder;
use Philiagus\Figment\Container\Contract\Configuration;
use Philiagus\Figment\Migration\Contract\MigrationSource;

readonly class DirectorySource implements MigrationSource {

    public function __construct(
        private string $directory,
        private string $realm
    ) {}

    public function getMigrations(): array
    {
        $files = glob($this->directory . '/*.php');
        sort($files);
        $migrations = [];
        foreach($files as $fullPath) {
            $migrations[] = new DirectorySource\Migration($this->realm, $fullPath);
        }
        return $migrations;
    }

    public static function register(Configuration $configuration, string $directory, string $realm): ConstructorBuilder
    {
        return $configuration->constructed(self::class)
            ->parameterSet('directory', $directory)
            ->parameterSet('realm', $realm);
    }
}
