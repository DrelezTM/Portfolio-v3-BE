<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        $author = $this->createUser('author', 'cmt_idx');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Article 1',
            'slug' => 'article-1',
            'content' => '<p>Hello world</p>',
        ]);
        Comment::create([
            'article_id' => $article->id,
            'name' => 'Reader',
            'email' => 'reader@example.test',
            'message' => 'Nice!',
        ]);

        Sanctum::actingAs($author);
        $this->getJson('/api/v1/comments')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all comments success')
            ->assertJsonCount(1, 'comments.data');
    }

    public function test_store(): void
    {
        $author = $this->createUser('author', 'cmt_store');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Article 2',
            'slug' => 'article-2',
            'content' => '<p>Hello world</p>',
        ]);

        $this->postJson('/api/v1/comments', [
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'message' => 'Great post!',
            'article_id' => $article->id,
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create comment success')
            ->assertJsonPath('comment.is_approved', false);
    }

    public function test_approve(): void
    {
        $author = $this->createUser('author', 'cmt_approve');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Article 3',
            'slug' => 'article-3',
            'content' => '<p>Hello world</p>',
        ]);
        $comment = Comment::create([
            'article_id' => $article->id,
            'name' => 'Reader',
            'email' => 'reader@example.test',
            'message' => 'Pending comment',
            'is_approved' => false,
        ]);

        Sanctum::actingAs($author);
        $this->patchJson("/api/v1/comments/{$comment->id}/approve")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update comment approval status success')
            ->assertJsonPath('comment.is_approved', true);
    }

    public function test_destroy(): void
    {
        $author = $this->createUser('author', 'cmt_del');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Article 4',
            'slug' => 'article-4',
            'content' => '<p>Hello world</p>',
        ]);
        $comment = Comment::create([
            'article_id' => $article->id,
            'name' => 'Reader',
            'email' => 'reader@example.test',
            'message' => 'Delete me',
        ]);

        Sanctum::actingAs($author);
        $this->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete comment success');
    }

    public function test_author_cannot_view_or_moderate_other_authors_comments(): void
    {
        $owner = $this->createUser('author', 'cmt_owner');
        $otherAuthor = $this->createUser('author', 'cmt_other');
        $admin = $this->createUser('admin', 'cmt_admin');

        $article = Article::create([
            'user_id' => $owner->id,
            'title' => 'Owner Article',
            'slug' => 'owner-article',
            'content' => '<p>Hello world</p>',
        ]);
        $comment = Comment::create([
            'article_id' => $article->id,
            'name' => 'Reader',
            'email' => 'secret@example.test',
            'message' => 'Owner comment',
            'is_approved' => false,
        ]);

        // Another author cannot list, approve, or delete this comment
        Sanctum::actingAs($otherAuthor);
        $this->getJson('/api/v1/comments')
            ->assertStatus(200)
            ->assertJsonCount(0, 'comments.data');

        $this->patchJson("/api/v1/comments/{$comment->id}/approve")
            ->assertStatus(403);

        $this->deleteJson("/api/v1/comments/{$comment->id}")
            ->assertStatus(403);

        // Public serialization hides email
        $this->assertArrayNotHasKey('email', $comment->fresh()->toArray());

        // Admin can list and moderate any comment
        Sanctum::actingAs($admin);
        $this->getJson('/api/v1/comments')
            ->assertStatus(200)
            ->assertJsonCount(1, 'comments.data');

        $this->patchJson("/api/v1/comments/{$comment->id}/approve")
            ->assertStatus(200)
            ->assertJsonPath('comment.is_approved', true);
    }

    public function test_store_rejects_draft_article(): void
    {
        $author = $this->createUser('author', 'cmt_draft');
        $draft = Article::create([
            'user_id' => $author->id,
            'title' => 'Draft Article',
            'slug' => 'draft-article',
            'content' => '<p>Draft content</p>',
            'status' => 'draft',
        ]);

        $this->postJson('/api/v1/comments', [
            'name' => 'Visitor',
            'email' => 'visitor@example.test',
            'message' => 'Probing draft',
            'article_id' => $draft->id,
        ])->assertStatus(404);
    }

    public function test_store_rejects_oversized_fields(): void
    {
        $author = $this->createUser('author', 'cmt_max');
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Published Article',
            'slug' => 'published-article-max',
            'content' => '<p>Published content</p>',
            'status' => 'published',
        ]);

        $this->postJson('/api/v1/comments', [
            'name' => str_repeat('a', 256),
            'email' => str_repeat('b', 250) . '@example.test',
            'message' => str_repeat('c', 5001),
            'article_id' => $article->id,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'message']);
    }
}
