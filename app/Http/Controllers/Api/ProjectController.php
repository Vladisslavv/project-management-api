<?php

namespace App\Http\Controllers\Api;

use App\Events\ProjectCreatedEvent;
use App\Events\ProjectDeletedEvent;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{

    /** Get list of projects by user */
    public function index()
    {
        $projects = auth()->user()
            ->ownedProjects
            ->merge(auth()->user()->projects)
            ->unique('id'
            )->values();

        return response()->json($projects);
    }

    /** Store new project */
    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = auth()->user()->ownedProjects()->create($request->validated());
        event(new ProjectCreatedEvent($project->id));
        return response()->json($project, 201);
    }

    /** Update project */
    public function update(StoreProjectRequest $request, Project $project): JsonResponse
    {
        $project->update($request->validated());

        return response()->json($project);
    }

    /** Delete project
     * @throws \Throwable
     */
    public function destroy(Project $project): JsonResponse
    {
        DB::transaction(function () use ($project) {
            $assignedUsers = $project->users;
            $assignedUsers->push($project->owner);
            $projectName = $project->name;

            $project->delete();

            DB::afterCommit(function () use ($projectName, $assignedUsers) {
                event(new ProjectDeletedEvent(
                    projectName:  $projectName,
                    projectUsers:  $assignedUsers->pluck('id')->toArray(),
                ));
            });
        });

        return response()->json(true);
    }
}
