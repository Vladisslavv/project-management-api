<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class TaskDeletedEvent
{
    use Dispatchable;

    public function __construct(
        public string $taskName,
        public int $assigneeId,
    ) {}
}
