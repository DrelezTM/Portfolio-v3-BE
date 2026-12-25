<?php

namespace Tests\Feature;

use App\Models\Article;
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

    public function test_show_hides_other_users_draft_articles(): void
    {
        $owner = $this->createUser('author', 'prof_owner');
        $otherAuthor = $this->createUser('author', 'prof_other');
        $admin = $this->createUser('admin', 'prof_admin');

        Article::create([
            'user_id' => $owner->id,
            'title' => 'Published Post',
            'slug' => 'published-post',
            'content' => '<p>Published content</p>',
            'status' => 'published',
        ]);
        Article::create([
            'user_id' => $owner->id,
            'title' => 'Secret Draft',
            'slug' => 'secret-draft',
            'content' => '<p>Draft content</p>',
            'status' => 'draft',
        ]);

        // Another author sees only published articles
        Sanctum::actingAs($otherAuthor);
        $this->getJson('/api/v1/profiles/prof_owner')
            ->assertStatus(200)
            ->assertJsonCount(1, 'user.articles')
            ->assertJsonPath('user.articles.0.slug', 'published-post');

        // Owner sees both published and draft articles
        Sanctum::actingAs($owner);
        $this->getJson('/api/v1/profiles/prof_owner')
            ->assertStatus(200)
            ->assertJsonCount(2, 'user.articles');

        // Admin sees both published and draft articles
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/profiles/prof_owner')
            ->assertStatus(200)
            ->assertJsonCount(2, 'user.articles');
    }
}
