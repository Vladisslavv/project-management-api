<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    /** Assign user to task */
   public function assignToUser(Task $task, $userId): void
   {
       $task->assignee_id = $userId;
       $task->save();
   }
}
