<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'user_idx_admin'));

        $this->getJson('/api/v1/users')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all users success')
            ->assertJsonCount(1, 'users.data');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'user_store_admin'));

        $this->postJson('/api/v1/users', [
            'fullname' => 'New Author',
            'username' => 'new_author',
            'email' => 'new_author@example.test',
            'password' => 'Password123',
            'role' => 'author',
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create user success')
            ->assertJsonPath('user.username', 'new_author');
    }

    public function test_show(): void
    {
        $admin = $this->createUser('admin', 'user_show_admin');
        $target = $this->createUser('author', 'target_user');
        Sanctum::actingAs($admin);

        $this->getJson("/api/v1/users/{$target->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get user success')
            ->assertJsonPath('user.username', 'target_user');
    }

    public function test_update(): void
    {
        $admin = $this->createUser('admin', 'user_upd_admin');
        $target = $this->createUser('author', 'upd_target');
        Sanctum::actingAs($admin);

        $this->putJson("/api/v1/users/{$target->id}", [
            'fullname' => 'Promoted User',
            'email' => 'promoted@example.test',
            'role' => 'admin',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update user success')
            ->assertJsonPath('user.role', 'admin');
    }

    public function test_destroy(): void
    {
        $admin = $this->createUser('admin', 'user_del_admin');
        $target = $this->createUser('author', 'del_target');
        Sanctum::actingAs($admin);

        $this->deleteJson("/api/v1/users/{$target->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete user success');
    }
}
