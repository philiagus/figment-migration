<?php
declare(strict_types=1);

use Philiagus\Figment\Migration\Contract\TaskCollector;
use Philiagus\Figment\Migration\Migration;

return
    #[Migration('###name###', '###now###')]
    function (TaskCollector $tasks) {
        // todo: add tasks
    };
