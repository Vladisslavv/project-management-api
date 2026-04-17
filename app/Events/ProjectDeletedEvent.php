<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class ProjectDeletedEvent
{
    use Dispatchable;

    public function __construct(
      public string $projectName,
      public array $projectUsers,
    ) {}
}
