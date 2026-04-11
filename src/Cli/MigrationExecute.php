<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Cli;

use Philiagus\Figment\Cli\Contract\Command;
use Philiagus\Figment\Cli\Contract\Terminal;
use Philiagus\Figment\Cli\EscapeCode\Color;
use Philiagus\Figment\Cli\EscapeCode\Format;
use Philiagus\Figment\Container\Attribute\Inject;
use Philiagus\Figment\Container\Contract\Container;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Enum\Direction;
use Philiagus\Figment\Migration\MigrationService;

readonly class MigrationExecute implements Command
{

    public function __construct(
        #[Inject('figment.migration.service', MigrationService::class)] private MigrationService $service,
        #[Inject('figment.migration.persistence')] private Contract\Persistence $persistence,
        #[Inject] private Container $container
    )
    {
    }

    public function invoke(Terminal $terminal): int
    {
        if (!$this->persistence->hasInfrastructure()) {
            $terminal->stdout
                ->println('Persistence layer is not ready for migrations!', Color::RED)
                ->out(
                    Color::RED, 'Please use ',
                    Color::RED, Format::BOLD, 'migration:setup',
                    Color::RED, ' to setup and try again'
                );

            return 255;
        }
        $plan = $this->service->getMigrationPlan();


        $sequence = $plan->getExecutionSequence();
        $executors = [];
        $logger = new MigrationExecute\Logger($terminal->stdout);
        /**
         * @var Contract\Migration $migration
         */
        foreach ($sequence as $index => [$direction, $migration]) {
            $executors[$index] = $migration->closure->getExecutor($this->container, $logger);
        }

        foreach ($sequence as $index => [$direction, $migration]) {
            if ($direction === Direction::UP) {
                $terminal->stdout->out(
                    Color::GREEN, 'Up migrating ',
                    Color::GREEN, Format::BOLD, $migration->name
                )->ln();
                $executors[$index]->up();
                $this->persistence->logAsMigrated($migration);
            } else {
                $terminal->stdout->out(
                    Color::RED, 'Down migrating ',
                    Color::RED, Format::BOLD, $migration->name
                )->ln();
                $executors[$index]->down();
                $this->persistence->deleteFromLog($migration);
            }
        }

        return 0;
    }

    public function populateConfiguration(Command\ConfigurationReceiver $configuration): void
    {
        $configuration
            ->setName('migration:execute');
    }
}
