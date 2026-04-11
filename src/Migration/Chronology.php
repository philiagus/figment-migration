<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Migration;
use Philiagus\Figment\Migration\Contract;

readonly class Chronology implements Contract\Migration\Chronology
{
    public \DateTimeImmutable $dateTime;

    public function __construct(string $migrationName, public string $source) {

        $dateTime = \DateTimeImmutable::createFromFormat('!' . Contract\Migration\Chronology::DATE_TIME_FORMAT, $this->source);
        if(!$dateTime) {
            throw new \LogicException(
                "Chronology '$source' for '$migrationName' does not match expected format"
            );
        }
        $this->dateTime = $dateTime;
    }

    public function isBefore(Contract\Migration\Chronology $other): bool
    {
        return $this->dateTime < $other->dateTime;
    }

    public function isAfter(Contract\Migration\Chronology $other): bool
    {
        return $other->dateTime > $this->dateTime;
    }

    public function formatUTC(): string
    {
        return $this->dateTime
            ->setTimezone(new \DateTimeZone('UTC'))
            ->format(Contract\Migration\Chronology::DATE_TIME_FORMAT);
    }

    public function compare(Contract\Migration\Chronology $chronology): int
    {
        return $this->dateTime <=> $chronology->dateTime;
    }
}
