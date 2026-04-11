<?php
declare(strict_types=1);

namespace Philiagus\Figment\Migration;

use Attribute;

#[Attribute(\Attribute::TARGET_FUNCTION)]
readonly class Migration {
    public Migration\Chronology $chronology;

    /**
     * @param string $name
     * @param string $chronology Moment in time this migration is sequenced in, in format "Y-m-d H:i:s.u P"
     *                           Example: "2026-05-26 16:16:15.123456 +00:00"
     */
    public function __construct(public string $name, string $chronology) {
        $this->chronology = new Migration\Chronology($name, $chronology);
    }
}
