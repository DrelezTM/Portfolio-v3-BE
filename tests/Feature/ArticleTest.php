<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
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

    public function test_show_deduplicates_visitors_and_caches_country_lookup(): void
    {
        Http::fake([
            'ipapi.co/*' => Http::response('United States', 200),
        ]);

        $author = $this->createUser('author', 'art_vis');
        $article1 = Article::create([
            'user_id' => $author->id,
            'title' => 'Article One',
            'slug' => 'article-one',
            'content' => '<p>Content one</p>',
            'status' => 'published',
        ]);
        $article2 = Article::create([
            'user_id' => $author->id,
            'title' => 'Article Two',
            'slug' => 'article-two',
            'content' => '<p>Content two</p>',
            'status' => 'published',
        ]);

        // Repeat view on same article from same IP creates only 1 visitor row
        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->getJson("/api/v1/articles/{$article1->slug}")
            ->assertStatus(200);
        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->getJson("/api/v1/articles/{$article1->slug}")
            ->assertStatus(200);

        $this->assertSame(1, Visitor::where('article_id', $article1->id)->count());

        // Viewing a second article from the same IP reuses cached country lookup
        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])
            ->getJson("/api/v1/articles/{$article2->slug}")
            ->assertStatus(200);

        Http::assertSentCount(1);
    }
}
