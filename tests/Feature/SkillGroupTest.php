<?php

namespace Tests\Feature;

use App\Models\SkillGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class SkillGroupTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        SkillGroup::create(['name' => 'Backend']);

        $this->getJson('/api/v1/skills/groups')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all skill groups success')
            ->assertJsonCount(1, 'skills.data');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'sg_store'));

        $this->postJson('/api/v1/skills/groups', ['name' => 'Frontend'])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create skill group success')
            ->assertJsonPath('skill.name', 'Frontend');
    }

    public function test_show(): void
    {
        $group = SkillGroup::create(['name' => 'DevOps']);

        $this->getJson("/api/v1/skills/groups/{$group->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get skill group success')
            ->assertJsonPath('skill.name', 'DevOps');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'sg_upd'));
        $group = SkillGroup::create(['name' => 'Old Group']);

        $this->putJson("/api/v1/skills/groups/{$group->id}", ['name' => 'New Group'])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update skill group success')
            ->assertJsonPath('skill.name', 'New Group');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'sg_del'));
        $group = SkillGroup::create(['name' => 'Temp Group']);

        $this->deleteJson("/api/v1/skills/groups/{$group->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete skill group success');
    }
}
