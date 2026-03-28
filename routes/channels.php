<?php

use App\Models\Project;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('project.{projectId}', function ($user, int $projectId): bool {
    return Project::whereKey($projectId)->where('owner_id', $user->id)->exists();
});

Broadcast::channel('presence.project.{projectId}', function ($user, int $projectId): array|null {
    $isMember = Project::whereKey($projectId)->where('owner_id', $user->id)->exists();

    return $isMember ? ['id' => $user->id, 'name' => $user->name] : null;
});
