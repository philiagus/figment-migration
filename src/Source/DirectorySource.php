<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Source;

use Philiagus\Figment\Container\Contract\Configuration;
use Philiagus\Figment\Migration\Contract;
use Philiagus\Figment\Migration\Contract\Source;

readonly class DirectorySource implements Source
{

    public string $directory;

    public function __construct(string $directory, public bool $isWritable)
    {
        $dir = realpath($directory);
        if (!is_dir($dir)) {
            throw new \LogicException("Directory $directory does not exist");
        }
        $this->directory = $dir;
    }

    public static function register(Configuration $configuration, string $directory, bool $isWritable = false): void
    {
        $configuration->list('figment.migration.sources')->append(
            $configuration->constructed(self::class)
                ->parameterSet('directory', $directory)
                ->parameterSet('isWritable', $isWritable)
        );
    }

    public function getMigrations(): array
    {
        $files = glob($this->directory . DIRECTORY_SEPARATOR . '*.php');
        $migrations = [];
        foreach ($files as $fullPath) {
            $migrations[] = new DirectorySource\Migration($fullPath);
        }

        return $migrations;
    }

    public function createMigration(string $name): void
    {
        if (!$this->isWritable) {
            throw new \LogicException(
                "Trying to create migration on not-writable DirectorySource '{$this->directory}'"
            );
        }

        $cleanFileName = preg_replace('~[^0-9a-z-+]~iu', '_', strtr($name, ' ', '-'));
        $now = new \DateTimeImmutable();
        $cleanFileNameTime = $now->setTimezone(new \DateTimeZone('UTC'))->format('Ymd-His');
        $attempt = 0;
        do {
            $fileName = $cleanFileNameTime . '_' . $cleanFileName;
            if ($attempt > 0) $fileName .= "-$attempt";
            $fileName .= '.php';
            $attempt++;
        } while (is_file($this->directory . '/' . $fileName));
        $template = file_get_contents(__DIR__ . '/DirectorySource/template.tpl.php');
        file_put_contents(
            $this->directory . '/' . $fileName,
            str_replace(
                ['###name###', '###now###'],
                [$name, $now->format(Contract\Migration\Chronology::DATE_TIME_FORMAT)],
                $template
            )
        );
    }

    public function getLabel(): string
    {
        return 'Directory: ' . $this->directory;
    }
}
