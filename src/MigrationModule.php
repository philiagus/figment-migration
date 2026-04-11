<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Philiagus\Figment\Container\Contract\Configuration;

class MigrationModule
{

    public static function register(Configuration $configuration, string $directory): void
    {
        $service = $configuration->attributed(MigrationService::class);

        $configuration
            ->list('figment.cli.commands')
            ->append(
                Cli\MigrationSetup::class,
                Cli\MigrationStatus::class,
            );

        Source\DirectorySource::register($configuration, $directory);
    }

}
