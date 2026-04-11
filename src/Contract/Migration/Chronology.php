<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration\Contract\Migration;

interface Chronology
{
    public const string DATE_TIME_FORMAT = 'Y-m-d H:i:s.u P';

    public string $source {get;}
    public \DateTimeImmutable $dateTime {get;}

    public function isBefore(self $other): bool;

    public function isAfter(self $other): bool;

    public function formatUTC(): string;

    public function compare(Chronology $chronology): int;
}
