<?php

namespace Tests\Feature;

use App\Models\Journey;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class JourneyTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Journey::create([
            'type' => 'experience',
            'title' => 'Backend Dev',
            'organization' => 'Acme',
            'location' => 'Remote',
            'start_date' => '2025-01-01',
        ]);

        $this->getJson('/api/v1/journeys')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all journeys success')
            ->assertJsonCount(1, 'journeys.experience');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'jrn_store'));
        $tag = Tag::create(['name' => 'PHP', 'slug' => 'php']);

        $this->postJson('/api/v1/journeys', [
            'type' => 'education',
            'title' => 'Computer Science',
            'organization' => 'Tech University',
            'location' => 'Jakarta',
            'start_date' => '2024-09-01',
            'tag_ids' => [$tag->id],
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create journey success')
            ->assertJsonPath('journey.title', 'Computer Science');
    }

    public function test_show(): void
    {
        $journey = Journey::create([
            'type' => 'experience',
            'title' => 'Intern',
            'organization' => 'Studio',
            'location' => 'Bandung',
            'start_date' => '2024-01-01',
        ]);

        $this->getJson("/api/v1/journeys/{$journey->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get journey success')
            ->assertJsonPath('journey.title', 'Intern');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'jrn_upd'));
        $journey = Journey::create([
            'type' => 'experience',
            'title' => 'Old Role',
            'organization' => 'Studio',
            'location' => 'Bandung',
            'start_date' => '2024-01-01',
        ]);

        $this->putJson("/api/v1/journeys/{$journey->id}", [
            'type' => 'experience',
            'title' => 'Senior Role',
            'organization' => 'Studio',
            'location' => 'Bandung',
            'start_date' => '2024-01-01',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update journey success')
            ->assertJsonPath('journey.title', 'Senior Role');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'jrn_del'));
        $journey = Journey::create([
            'type' => 'experience',
            'title' => 'Temp Role',
            'organization' => 'Studio',
            'location' => 'Bandung',
            'start_date' => '2024-01-01',
        ]);

        $this->deleteJson("/api/v1/journeys/{$journey->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete journey success');
    }
}
