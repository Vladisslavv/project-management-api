<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\TaskDeletedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskDeletedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $taskName,
        public int $assigneeId,
    ) {}

    public function handle(): void
    {
        $assignee = User::findOrFail($this->assigneeId);

        $assignee->notify(new TaskDeletedNotification(
            taskName: $this->taskName
        ));
    }
}
