<?php

namespace App\Listeners;

use App\Events\TaskDeletedEvent;
use App\Jobs\SendTaskDeletedNotificationJob;

class HandleTaskDeletedListener
{
    public function __construct() {}

    public function handle(TaskDeletedEvent $event): void
    {
        dispatch(new SendTaskDeletedNotificationJob(
            taskName: $event->taskName,
            assigneeId: $event->assigneeId,
        ));
    }
}
