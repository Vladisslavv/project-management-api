<?php

namespace App\Jobs;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskUpdatedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendTaskUpdatedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;

    public function __construct(
        public int $taskId,
        public int $initiatorId,
    ) {}

    public function handle(): void
    {
        $task = Task::findOrFail($this->taskId);
        $initiator = User::findOrFail($this->initiatorId);

        // Notify assignee if task was updated by creator
        logger(print_r(auth()->user(), true));
        if ($task->createdBy()->is($initiator)) {
            $task->assignee->notify(new TaskUpdatedNotification($task));
        }

        // Notify creator if task was updated by assignee
        if ($task->assignee()->is($initiator)) {
            $task->createdBy->notify(new TaskUpdatedNotification($task));
        }
    }
}
