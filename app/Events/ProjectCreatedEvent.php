<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class ProjectCreatedEvent
{
    use Dispatchable;

    public function __construct(
        public int $projectId
    ) {}
}
