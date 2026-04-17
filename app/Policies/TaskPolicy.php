<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;

    public function update(User $user, Task $task): bool
    {
        return $task->createdBy()->is($user) || $task->assignee()->is($user);
    }

    public function delete(User $user, Task $task): bool
    {
        return $task->createdBy()->is($user);
    }

    public function assign(User $user, Task $task): bool
    {
        return $task->createdBy()->is($user) || $task->assignee()->is($user);
    }
}
