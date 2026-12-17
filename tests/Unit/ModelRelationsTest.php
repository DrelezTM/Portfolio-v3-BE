<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Journey;
use App\Models\Project;
use App\Models\SkillGroup;
use App\Models\SkillItem;
use App\Models\Tag;
use App\Models\User;
use App\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ModelRelationsTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'author', string $suffix = '1'): User
    {
        $user = new User();
        $user->forceFill([
            'fullname' => "Test User {$suffix}",
            'username' => "testuser_{$suffix}",
            'email' => "user{$suffix}@example.test",
            'password' => Hash::make('Password123'),
            'role' => $role,
        ]);
        $user->save();

        return $user;
    }

    public function test_user_hides_password_and_guards_role_mass_assignment(): void
    {
        $user = User::create([
            'fullname' => 'Safe User',
            'username' => 'safe_user',
            'email' => 'safe@example.test',
            'password' => Hash::make('Password123'),
            'role' => 'admin',
        ]);

        $fresh = $user->fresh();
        $this->assertNotEquals('admin', $fresh->role);
        $this->assertArrayNotHasKey('password', $fresh->toArray());
    }

    public function test_article_relations_and_visitor_count(): void
    {
        $user = $this->createUser('admin', 'art');
        $category = Category::create([
            'name' => 'Backend',
            'slug' => 'backend',
            'description' => 'Backend topics',
        ]);

        $article = Article::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Testing Laravel',
            'slug' => 'testing-laravel',
            'description' => 'Desc',
            'content' => '<p>Hello world</p>',
            'status' => 'published',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'name' => 'Reader',
            'email' => 'reader@example.test',
            'message' => 'Nice post!',
            'is_approved' => true,
        ]);

        Visitor::create([
            'article_id' => $article->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'country' => 'Localhost',
            'os' => 'Windows 10',
            'browser' => 'Chrome',
        ]);

        $loaded = Article::with(['user', 'category', 'comments', 'visitors'])->find($article->id);

        $this->assertEquals($user->id, $loaded->user->id);
        $this->assertEquals($category->id, $loaded->category->id);
        $this->assertCount(1, $loaded->comments);
        $this->assertCount(1, $loaded->visitors);
        $this->assertEquals(1, $loaded->total_visitor);
        $this->assertCount(1, $category->articles);
        $this->assertCount(1, $user->articles);
    }

    public function test_tag_links_to_both_projects_and_journeys(): void
    {
        $tag = Tag::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
            'description' => 'PHP framework',
        ]);

        $project = Project::create([
            'name' => 'Demo App',
            'description' => 'Demo project',
        ]);
        $project->tags()->sync([$tag->id]);

        $journey = Journey::create([
            'type' => 'experience',
            'title' => 'Backend Dev',
            'organization' => 'Acme Corp',
            'location' => 'Remote',
            'start_date' => '2025-01-01',
        ]);
        $journey->tags()->sync([$tag->id]);

        $this->assertCount(1, $tag->projects);
        $this->assertCount(1, $tag->journeys);
        $this->assertEquals('Laravel', $project->tags->first()->name);
        $this->assertEquals('Laravel', $journey->tags->first()->name);
    }

    public function test_skill_group_and_skill_item_relation(): void
    {
        $group = SkillGroup::create(['name' => 'Backend']);
        $item = SkillItem::create([
            'skill_group_id' => $group->id,
            'name' => 'Laravel',
            'icon' => '/assets/icons/laravel.svg',
        ]);

        $this->assertCount(1, $group->items);
        $this->assertEquals($group->id, $item->group->id);
    }
}
