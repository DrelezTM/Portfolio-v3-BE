<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        $author = $this->createUser('author', 'post_idx');
        Article::create([
            'user_id' => $author->id,
            'title' => 'Author Post',
            'slug' => 'author-post',
            'content' => '<p>Hello world</p>',
        ]);

        Sanctum::actingAs($author);
        $this->getJson('/api/v1/posts')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all articles success')
            ->assertJsonCount(1, 'articles.data');
    }

    public function test_store(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser('author', 'post_store'));

        $this->postJson('/api/v1/posts', [
            'title' => 'New Post',
            'slug' => 'new-post',
            'content' => '<p>Sample</p><pre><code class="language-php">echo 1;</code></pre>',
            'thumbnail' => UploadedFile::fake()->image('thumb.png'),
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create article success')
            ->assertJsonPath('article.slug', 'new-post');
    }

    public function test_update(): void
    {
        $author = $this->createUser('author', 'post_upd');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Old Title',
            'slug' => 'old-title',
            'content' => '<p>Old content</p>',
        ]);

        Sanctum::actingAs($author);
        $this->postJson("/api/v1/posts/{$article->id}", [
            'title' => 'Updated Title',
            'slug' => 'updated-title',
            'content' => '<p>Updated content here</p>',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update article success')
            ->assertJsonPath('article.slug', 'updated-title');
    }

    public function test_destroy(): void
    {
        $author = $this->createUser('author', 'post_del');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Delete Post',
            'slug' => 'delete-post',
            'content' => '<p>Delete content</p>',
        ]);

        Sanctum::actingAs($author);
        $this->deleteJson("/api/v1/posts/{$article->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete article success');
    }

    public function test_upload_image(): void
    {
        Storage::fake('public');
        Sanctum::actingAs($this->createUser('author', 'post_img'));

        $this->postJson('/api/v1/posts/upload-image', [
            'image' => UploadedFile::fake()->image('inline.png'),
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Upload image success')
            ->assertJsonStructure(['message', 'path', 'url']);
    }

    public function test_store_rejects_oversized_content(): void
    {
        Sanctum::actingAs($this->createUser('author', 'post_max'));

        $this->postJson('/api/v1/posts', [
            'title' => 'Huge Post',
            'slug' => 'huge-post',
            'content' => str_repeat('a', 100001),
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['content']);
    }

    public function test_upload_image_enforces_per_user_quota(): void
    {
        Storage::fake('public');
        $author = $this->createUser('author', 'post_quota');
        Sanctum::actingAs($author);

        for ($i = 0; $i < 20; $i++) {
            $this->postJson('/api/v1/posts/upload-image', [
                'image' => UploadedFile::fake()->image("img_{$i}.png"),
            ])->assertStatus(201);
        }

        $this->postJson('/api/v1/posts/upload-image', [
            'image' => UploadedFile::fake()->image('img_over.png'),
        ])->assertStatus(429);
    }
}
