<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Cli;

use Philiagus\Figment\Cli\Contract\Command;
use Philiagus\Figment\Cli\Contract\Terminal;
use Philiagus\Figment\Cli\EscapeCode\Color;
use Philiagus\Figment\Cli\EscapeCode\Format;
use Philiagus\Figment\Container\Attribute\Instance;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Enum\MigrationStatus;
use Philiagus\Figment\Migration\MigrationStatusDTO;

class MigrationSetup implements Command
{

    public function __construct(
        #[Instance('figment.migration.persistence')] private Contract\Persistence $persistence
    )
    {
    }

    public function invoke(Terminal $terminal): int
    {
        $out = $terminal->stdout();
        if ($this->persistence->hasInfrastructure()) {
            $out->out(Color::GREEN, 'Migration persistence infrastructure already exists');

            return 0;
        }
        if ($this->persistence->isSafeForInfrastructure()) {
            $out->println('The persistence does not seem to be safe for setting up migration infrastructure!', Color::RED, Format::BOLD);
        }
        retry:
        $out->print('Do you want to create the infrastructure? [yes|no] ');
        $response = match ($terminal->stdin()->readLine()) {
            'yes' => true,
            'no' => false,
            default => null
        };
        if ($response === null) {
            $out->out(
                'You have to respond exactly with ',
                Color::GREEN, 'yes',
                ' or ',
                Color::RED, 'no',
                '!'
            )->ln();
            goto retry;
        }
        if ($response === false) {
            return 1;
        }
        if ($response === false) {
            return 1;
        }

        $this->persistence->createInfrastructure();
        $this->persistence->setStatus(new MigrationStatusDTO(MigrationStatus::IDLE));

        return 0;
    }

    public function populateConfiguration(Command\ConfigurationReceiver $configuration): void
    {
        $configuration
            ->setName('migration:setup');
    }
}
