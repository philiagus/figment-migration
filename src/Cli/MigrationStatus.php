<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Cli;

use Philiagus\Figment\Cli\Contract\Command;
use Philiagus\Figment\Cli\Contract\Terminal;
use Philiagus\Figment\Cli\EscapeCode\Color;
use Philiagus\Figment\Cli\EscapeCode\Format;
use Philiagus\Figment\Container\Attribute\Inject;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Enum\Direction;
use Philiagus\Figment\Migration\MigrationService;

class MigrationStatus implements Command
{

    public function __construct(
        #[Inject('figment.migration.service', MigrationService::class)] private MigrationService $service,
        #[Inject('figment.migration.persistence')] private Contract\Persistence $persistence
    )
    {
    }

    public function invoke(Terminal $terminal): int
    {
        if (!$this->persistence->hasInfrastructure()) {
            $terminal->stdout->print('Persistence layer is not ready for migrations!', Color::RED)
                ->out(
                    Color::RED, 'Please use ',
                    Color::RED, Format::BOLD, 'migration:setup',
                    Color::RED, ' to setup and try again'
                );

            return 255;
        }
        $tree = $this->service->getMigrationPlan();
        foreach ($tree->getExecutionSequence() as [$direction, $migration]) {
            if ($direction === Direction::DOWN) {
                $terminal->stdout->print('DOWN', Color::RED, Format::BOLD);
            } else {
                $terminal->stdout->print('UP', Color::GREEN, Format::BOLD);
            }
            $terminal->stdout->println(' ' . $migration->name);
        }

        return 0;
    }

    public function populateConfiguration(Command\ConfigurationReceiver $configuration): void
    {
        $configuration
            ->setName('migration:status');
    }
}
