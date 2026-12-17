<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        $author = $this->createUser('author', 'art_idx');
        Article::create([
            'user_id' => $author->id,
            'title' => 'Published Article',
            'slug' => 'published-article',
            'content' => '<p>Public content</p>',
            'status' => 'published',
        ]);

        $this->getJson('/api/v1/articles')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all articles success')
            ->assertJsonCount(1, 'articles.data');
    }

    public function test_show(): void
    {
        $author = $this->createUser('author', 'art_show');
        $category = Category::create(['name' => 'Tech', 'slug' => 'tech']);

        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Detail Article',
            'slug' => 'detail-article',
            'description' => 'Article summary',
            'content' => '<p>Full content</p>',
            'status' => 'published',
        ]);

        $this->getJson('/api/v1/articles/detail-article')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get article success')
            ->assertJsonPath('article.slug', 'detail-article')
            ->assertJsonStructure(['message', 'article', 'latest_articles']);
    }
}
