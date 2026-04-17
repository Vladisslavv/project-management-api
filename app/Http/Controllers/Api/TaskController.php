<?php

namespace App\Http\Controllers\Api;

use App\Events\TaskDeletedEvent;
use App\Events\TaskUpdatedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\AssignUserToTaskRequest;
use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class TaskController extends Controller
{

    public function __construct(
        protected TaskService $taskService
    ) {}

    /** Get all user tasks */
    public function index(): JsonResponse
    {
        $tasks = auth()->user()
            ->tasks
            ->merge(auth()->user()->assignedTasks)
            ->unique('id')
            ->values();

        return response()->json($tasks);
    }

    /** Store new task */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = auth()->user()->tasks()->create($request->validated());
        return response()->json($task, 201);
    }

    /** Update task */
    public function update(StoreTaskRequest $request, Task $task): JsonResponse
    {
        $task->update($request->validated());
        event(new TaskUpdatedEvent($task->id, auth()->user()->id));
        return response()->json($task);
    }

    /** Delete task
     * @throws Throwable
     */
    public function destroy(Task $task)
    {
        DB::transaction(function () use ($task) {
            $taskName = $task->name;
            $assigneeId = $task->assignee_id;
            $task->delete();

            DB::afterCommit(function () use ($taskName, $assigneeId) {
                event(new TaskDeletedEvent(
                    taskName:  $taskName,
                    assigneeId:  $assigneeId,
                ));
            });
        });

        $task->delete();
        return response()->json(true);
    }

    /** Assign task to user */
    public function assign(AssignUserToTaskRequest $request, Task $task): JsonResponse
    {
        $this->taskService->assignToUser($task, $request->validated());
        return response()->json($task);
    }
}
