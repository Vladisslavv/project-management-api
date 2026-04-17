<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class TaskUpdatedEvent
{
    use Dispatchable;

    public function __construct(
        public int $taskId,
        public int $initiatorId,
    ){}
}
