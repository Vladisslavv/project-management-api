<?php

namespace App\Jobs;

use App\Models\Project;
use App\Models\User;
use App\Notifications\ProjectCreatedNotification as ProjectCreatedNotification;
use App\Notifications\ProjectDeletedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendProjectDeletedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;

    public function __construct(
        public string $projectName,
        public array $projectUsers
    ) {}

    public function handle(): void
    {
        $usersToNotify = User::whereIn('id', $this->projectUsers)->get();

        foreach ($usersToNotify as $user) {
            $user->notify(new ProjectDeletedNotification(
                projectName: $this->projectName,
            ));
        }
    }
}
