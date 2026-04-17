<?php

namespace App\Listeners;

use App\Events\ProjectCreatedEvent as ProjectCreatedEvent;
use App\Jobs\SendProjectCreatedNotificationJob;

class HandleProjectCreatedListener
{
    public function __construct() {}

    public function handle(ProjectCreatedEvent $event): void
    {
        dispatch(new SendProjectCreatedNotificationJob($event->projectId));
    }
}
