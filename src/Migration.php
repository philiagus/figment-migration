<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Attribute;

#[Attribute(\Attribute::TARGET_FUNCTION)]
readonly class Migration {
    public \DateTimeImmutable $chronology;

    private const string CHRONOLOGY_FORMAT = '!Y-m-d H:i:s.u P';

    /**
     * @param string $name
     * @param string $chronology Moment in time this migration is sequenced in, in format "Y-m-d H:i:s.u P"
     *                           Example: "2026-05-26 16:16:15.123456 +00:00"
     */
    public function __construct(public string $name, string $chronology) {
        $createdAt = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:sP', $chronology);
        if(!$createdAt) {
            throw new \LogicException(
                "$chronology for {$this->name} does not match expected format 'c'"
            );
        }
        $this->chronology = \DateTimeImmutable::createFromFormat(self::CHRONOLOGY_FORMAT, $chronology);
    }
}
