<?php

namespace Salekur\Enum\Tests\Fixtures;

use Salekur\Enum\Enum;

class Status extends Enum {
    const IN_PROGRESS = 'in_progress';
    const READ_ONLY = 'read-only';
    const DONE = 'done';
}
