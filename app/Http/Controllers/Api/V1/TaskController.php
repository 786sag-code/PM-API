<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\TaskUpdated;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaskController extends Controller
{
    public function index(Project $project): AnonymousResourceCollection
    {
        abort_if($project->owner_id !== auth()->id(), 403);

        $tasks = $project->tasks()->with('assignee')->latest()->paginate(50);

        return TaskResource::collection($tasks);
    }

    public function store(StoreTaskRequest $request, Project $project): JsonResponse
    {
        abort_if($project->owner_id !== auth()->id(), 403);

        $task = $project->tasks()->create($request->validated());
        $task->load('assignee');

        TaskUpdated::dispatch($task);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Task $task): TaskResource
    {
        abort_if($task->project->owner_id !== auth()->id(), 403);

        return new TaskResource($task->load('assignee'));
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        abort_if($task->project->owner_id !== auth()->id(), 403);

        $task->update($request->validated());
        $task->load('assignee');

        TaskUpdated::dispatch($task);

        return new TaskResource($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        abort_if($task->project->owner_id !== auth()->id(), 403);

        $task->delete();

        return response()->json(status: 204);
    }
}
