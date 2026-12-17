<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_me(): void
    {
        $user = $this->createUser('author', 'me_user');
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/profiles')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get user success')
            ->assertJsonPath('user.username', 'me_user');
    }

    public function test_show(): void
    {
        $user = $this->createUser('author', 'show_user');
        Sanctum::actingAs($user);

        $this->getJson('/api/v1/profiles/show_user')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get user success')
            ->assertJsonPath('user.username', 'show_user');
    }

    public function test_update(): void
    {
        $user = $this->createUser('author', 'upd_user');
        Sanctum::actingAs($user);

        $this->putJson('/api/v1/profiles', [
            'fullname' => 'Updated Fullname',
            'email' => 'updated_profile@example.test',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update user success')
            ->assertJsonPath('user.fullname', 'Updated Fullname');
    }

    public function test_destroy(): void
    {
        $user = $this->createUser('author', 'del_user');
        Sanctum::actingAs($user);

        $this->deleteJson('/api/v1/profiles')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete user success');
    }
}
