<?php

namespace App\Jobs;

use App\Models\Project;
use App\Notifications\ProjectCreatedNotification as ProjectCreatedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendProjectCreatedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;

    public function __construct(
        public int $projectId
    ) {}

    public function handle(): void
    {
        $project = Project::findOrFail($this->projectId);
        $project->owner->notify(
            new ProjectCreatedNotification($project)
        );
    }
}
