<?php

namespace Tests\Feature;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $this->getJson('/api/v1/tags')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all tags success')
            ->assertJsonCount(1, 'tags.data');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('author', 'tag_store'));

        $this->postJson('/api/v1/tags', [
            'name' => 'ReactJS',
            'slug' => 'reactjs',
            'description' => 'Frontend library',
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create tag success')
            ->assertJsonPath('tag.slug', 'reactjs');
    }

    public function test_show(): void
    {
        Tag::create(['name' => 'Docker', 'slug' => 'docker']);

        $this->getJson('/api/v1/tags/docker')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get tag success')
            ->assertJsonPath('tag.slug', 'docker');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'tag_update'));
        $tag = Tag::create(['name' => 'Old Tag', 'slug' => 'old-tag']);

        $this->putJson("/api/v1/tags/{$tag->id}", [
            'name' => 'New Tag',
            'slug' => 'new-tag',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update tag success')
            ->assertJsonPath('tag.slug', 'new-tag');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'tag_del'));
        $tag = Tag::create(['name' => 'Temp Tag', 'slug' => 'temp-tag']);

        $this->deleteJson("/api/v1/tags/{$tag->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete tag success');
    }

    public function test_author_cannot_update_or_delete_tag(): void
    {
        Sanctum::actingAs($this->createUser('author', 'tag_forbidden'));
        $tag = Tag::create(['name' => 'Shared Tag', 'slug' => 'shared-tag']);

        $this->putJson("/api/v1/tags/{$tag->id}", [
            'name' => 'Hacked Tag',
            'slug' => 'hacked-tag',
        ])->assertStatus(403);

        $this->deleteJson("/api/v1/tags/{$tag->id}")
            ->assertStatus(403);
    }
}
