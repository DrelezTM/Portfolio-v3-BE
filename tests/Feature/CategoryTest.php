<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Category::create(['name' => 'Backend', 'slug' => 'backend']);

        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all categories success')
            ->assertJsonCount(1, 'categories.data');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('author', 'cat_store'));

        $this->postJson('/api/v1/categories', [
            'name' => 'Web Dev',
            'slug' => 'web-dev',
            'description' => 'Web development articles',
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create category success')
            ->assertJsonPath('category.slug', 'web-dev');
    }

    public function test_show(): void
    {
        Category::create(['name' => 'Frontend', 'slug' => 'frontend']);

        $this->getJson('/api/v1/categories/frontend')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get category success')
            ->assertJsonPath('category.slug', 'frontend');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'cat_update'));
        $category = Category::create(['name' => 'Old', 'slug' => 'old']);

        $this->putJson("/api/v1/categories/{$category->id}", [
            'name' => 'New Name',
            'slug' => 'new-name',
            'description' => 'Updated',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update category success')
            ->assertJsonPath('category.slug', 'new-name');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'cat_del'));
        $category = Category::create(['name' => 'Temp', 'slug' => 'temp']);

        $this->deleteJson("/api/v1/categories/{$category->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete category success');
    }

    public function test_author_cannot_update_or_delete_category(): void
    {
        Sanctum::actingAs($this->createUser('author', 'cat_forbidden'));
        $category = Category::create(['name' => 'Shared', 'slug' => 'shared']);

        $this->putJson("/api/v1/categories/{$category->id}", [
            'name' => 'Hacked',
            'slug' => 'hacked',
        ])->assertStatus(403);

        $this->deleteJson("/api/v1/categories/{$category->id}")
            ->assertStatus(403);
    }

    public function test_index_excludes_draft_articles(): void
    {
        $author = $this->createUser('author', 'cat_draft_author');
        $category = Category::create(['name' => 'Security', 'slug' => 'security']);

        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Public Article',
            'slug' => 'public-article',
            'content' => '<p>Public</p>',
            'status' => 'published',
        ]);
        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Hidden Draft',
            'slug' => 'hidden-draft',
            'content' => '<p>Draft</p>',
            'status' => 'draft',
        ]);

        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJsonCount(1, 'categories.data.0.articles')
            ->assertJsonPath('categories.data.0.articles.0.slug', 'public-article');
    }
}
