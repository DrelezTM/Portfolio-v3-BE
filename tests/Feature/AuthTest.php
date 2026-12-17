<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_register(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'fullname' => 'Yazid Tester',
            'username' => 'yazid_test',
            'email' => 'yazid_test@example.test',
            'password' => 'Secret123!',
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Register success')
            ->assertJsonPath('user.role', 'author');
    }

    public function test_login(): void
    {
        $this->createUser('admin', 'admin_user');

        $this->postJson('/api/v1/auth/login', [
            'user' => 'admin_user',
            'password' => 'Password123',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Login success')
            ->assertJsonStructure(['message', 'user' => ['accessToken']]);
    }

    public function test_logout(): void
    {
        $user = $this->createUser('author', 'logout_user');
        $token = $user->createToken('authToken')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Logout success');
    }
}
