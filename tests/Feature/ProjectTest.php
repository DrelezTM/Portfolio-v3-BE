<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Project::create(['name' => 'Demo Project']);

        $this->getJson('/api/v1/projects')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all projects success')
            ->assertJsonCount(1, 'projects.data');
    }

    public function test_store(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser('admin', 'proj_admin'));
        $tag = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $this->postJson('/api/v1/projects', [
            'name' => 'TaskFlow',
            'description' => 'Project manager',
            'thumbnail' => UploadedFile::fake()->image('screen.png'),
            'tag_ids' => [$tag->id],
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create project success')
            ->assertJsonPath('project.name', 'TaskFlow');
    }

    public function test_show(): void
    {
        $project = Project::create(['name' => 'Show Project']);

        $this->getJson("/api/v1/projects/{$project->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get project success')
            ->assertJsonPath('project.name', 'Show Project');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'proj_upd'));
        $project = Project::create(['name' => 'Old Project']);

        $this->postJson("/api/v1/projects/{$project->id}", [
            'name' => 'Updated Project',
            'description' => 'Updated desc',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update project success')
            ->assertJsonPath('project.name', 'Updated Project');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'proj_del'));
        $project = Project::create(['name' => 'Delete Project']);

        $this->deleteJson("/api/v1/projects/{$project->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete project success');
    }
}
