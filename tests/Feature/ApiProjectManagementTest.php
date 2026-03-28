<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiProjectManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_project(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, ['projects:write']);

        $response = $this->postJson('/api/v1/projects', [
            'name' => 'Shipping Platform',
            'description' => 'Project for production release',
        ]);

        $response->assertCreated()->assertJsonPath('data.name', 'Shipping Platform');
    }

    public function test_user_only_sees_own_projects(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Project::factory()->create(['owner_id' => $user->id]);
        Project::factory()->create(['owner_id' => $otherUser->id]);

        Sanctum::actingAs($user, ['projects:read']);

        $response = $this->getJson('/api/v1/projects');

        $response->assertOk()->assertJsonCount(1, 'data');
    }
}
