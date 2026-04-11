<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Cli;

use Philiagus\Figment\Cli\Contract\Command;
use Philiagus\Figment\Cli\Contract\Terminal;
use Philiagus\Figment\Cli\EscapeCode\Color;
use Philiagus\Figment\Cli\EscapeCode\Format;
use Philiagus\Figment\Container\Attribute\Inject;
use Philiagus\Figment\Container\Contract\InstanceList;
use Philiagus\Figment\Container\EmptyInstanceList;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\MigrationService;

class MigrationNew implements Command
{

    public function __construct(
        #[Inject('figment.migration.service', MigrationService::class)] private MigrationService $service,
        #[Inject('figment.migration.sources')] private InstanceList $sources = new EmptyInstanceList()
    )
    {
    }

    public function invoke(Terminal $terminal): int
    {
        $writableSources = [];
        foreach ($this->sources->traverseInstances(Contract\Source::class) as $source) {
            if ($source->isWritable) $writableSources[] = $source;
        }

        switch(count($writableSources)) {
            case 0:
                $terminal->stderr->println("No writable migration sources are defined");
                return 255;
            case 1:
                $source = $writableSources[0];
                break;
            default:
                $terminal->stdout
                    ->out(Format::BOLD, "Please select a target writable migration source:")
                    ->ln();
                $index = 1;
                foreach($writableSources as $source) {
                    $terminal->stdout
                        ->out(
                            Format::BOLD, Color::GREEN, (string)$index,
                            Color::GREEN, ') ',
                            $source->label
                        )->ln();
                }
                $source = null;
                do {
                    $terminal->stdout->print("Please select your desired location: ");
                    $input = $terminal->stdin->readLine();
                    if(preg_match('~^[0-9]+$~', $input)) {
                        $source = $writableSources[$input - 1] ?? null;
                    }
                } while($source === null);
                break;
        }

        $sourceTree = $this->service->getSourceTree();
        while(true) {
            $terminal->stdout->print('Please define the name of the migration: ');
            $name = $terminal->stdin->readLine();
            if(!$sourceTree->has($name)) {
                break;
            }
            $terminal->stdout->out(Color::RED, 'This name already exists, please select another one')->ln();
        }
        $source->createMigration($name);

        return 0;
    }

    public function populateConfiguration(Command\ConfigurationReceiver $configuration): void
    {
        $configuration
            ->setName('migration:new');
    }
}
