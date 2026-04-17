<?php

namespace App\Listeners;

use App\Events\ProjectDeletedEvent;
use App\Jobs\SendProjectDeletedNotificationJob;

class HandleProjectDeletedListener
{
    public function __construct() {}

    public function handle(ProjectDeletedEvent $event): void
    {
        dispatch(new SendProjectDeletedNotificationJob(
            projectName: $event->projectName,
            projectUsers: $event->projectUsers,
        ));
    }
}
