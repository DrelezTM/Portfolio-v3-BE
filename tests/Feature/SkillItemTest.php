<?php

namespace Tests\Feature;

use App\Models\SkillGroup;
use App\Models\SkillItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class SkillItemTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        $group = SkillGroup::create(['name' => 'Backend']);
        SkillItem::create([
            'skill_group_id' => $group->id,
            'name' => 'Laravel',
            'icon' => '/assets/icons/laravel.svg',
        ]);

        $this->getJson('/api/v1/skills/items')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all skill items success')
            ->assertJsonCount(1, 'skills.data');
    }

    public function test_store(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser('admin', 'si_store'));
        $group = SkillGroup::create(['name' => 'Backend']);

        $svg = UploadedFile::fake()->createWithContent(
            'php.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"></svg>'
        );

        $this->postJson('/api/v1/skills/items', [
            'skill_group_id' => $group->id,
            'name' => 'PHP',
            'icon' => $svg,
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create skill item success')
            ->assertJsonPath('skill.name', 'PHP');
    }

    public function test_show(): void
    {
        $group = SkillGroup::create(['name' => 'Frontend']);
        $item = SkillItem::create([
            'skill_group_id' => $group->id,
            'name' => 'ReactJS',
            'icon' => '/assets/icons/reactjs.svg',
        ]);

        $this->getJson("/api/v1/skills/items/{$item->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get skill item success')
            ->assertJsonPath('skill.name', 'ReactJS');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'si_upd'));
        $group = SkillGroup::create(['name' => 'Frontend']);
        $item = SkillItem::create([
            'skill_group_id' => $group->id,
            'name' => 'React',
            'icon' => '/assets/icons/reactjs.svg',
        ]);

        $this->postJson("/api/v1/skills/items/{$item->id}", [
            'name' => 'ReactJS',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update skill item success')
            ->assertJsonPath('skill.name', 'ReactJS');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'si_del'));
        $group = SkillGroup::create(['name' => 'Frontend']);
        $item = SkillItem::create([
            'skill_group_id' => $group->id,
            'name' => 'Temp Skill',
            'icon' => '/assets/icons/reactjs.svg',
        ]);

        $this->deleteJson("/api/v1/skills/items/{$item->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete skill item success');
    }

    public function test_store_sanitizes_malicious_svg_upload(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser('admin', 'si_xss'));
        $group = SkillGroup::create(['name' => 'Security']);

        $maliciousSvg = UploadedFile::fake()->createWithContent(
            'xss.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(2)</script><a href="javascript:alert(3)"><path d="M0 0h10v10H0z" onclick="alert(4)"/></a></svg>'
        );

        $response = $this->postJson('/api/v1/skills/items', [
            'skill_group_id' => $group->id,
            'name' => 'SanitizedIcon',
            'icon' => $maliciousSvg,
        ])->assertStatus(201);

        $storedPath = $response->json('skill.icon');
        $storedContent = Storage::disk('public')->get($storedPath);

        $this->assertStringNotContainsString('<script', $storedContent);
        $this->assertStringNotContainsString('onload', $storedContent);
        $this->assertStringNotContainsString('onclick', $storedContent);
        $this->assertStringNotContainsString('javascript:', $storedContent);
        $this->assertStringContainsString('<path', $storedContent);
    }
}
