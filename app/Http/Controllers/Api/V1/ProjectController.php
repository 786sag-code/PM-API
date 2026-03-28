<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $cacheKey = 'projects:user:'.auth()->id();

        $projects = Cache::remember($cacheKey, 60, function () {
            return Project::query()
                ->where('owner_id', auth()->id())
                ->with('owner')
                ->withCount('tasks')
                ->latest()
                ->paginate(20);
        });

        return ProjectResource::collection($projects);
    }

    public function store(StoreProjectRequest $request): JsonResponse
    {
        $project = Project::create([
            'owner_id' => auth()->id(),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);

        Cache::forget('projects:user:'.auth()->id());

        return (new ProjectResource($project->load('owner')->loadCount('tasks')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Project $project): ProjectResource
    {
        abort_if($project->owner_id !== auth()->id(), 403);

        $project->load(['owner', 'tasks.assignee'])->loadCount('tasks');

        return new ProjectResource($project);
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        abort_if($project->owner_id !== auth()->id(), 403);

        $project->update($request->validated());
        Cache::forget('projects:user:'.auth()->id());

        return new ProjectResource($project->fresh()->load('owner')->loadCount('tasks'));
    }

    public function destroy(Project $project): JsonResponse
    {
        abort_if($project->owner_id !== auth()->id(), 403);

        $project->delete();
        Cache::forget('projects:user:'.auth()->id());

        return response()->json(status: 204);
    }
}
