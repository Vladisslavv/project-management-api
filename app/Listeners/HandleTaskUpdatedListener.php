<?php

namespace App\Listeners;

use App\Events\TaskUpdatedEvent;
use App\Jobs\SendTaskUpdatedNotificationJob;

class HandleTaskUpdatedListener
{
    public function __construct() {}

    public function handle(TaskUpdatedEvent $event): void
    {
        dispatch(new SendTaskUpdatedNotificationJob($event->taskId, $event->initiatorId));
    }
}
