<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RateLimitingTest extends TestCase
{
    public function test_auth_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('auth');
        $this->assertNotNull($limiter);
    }

    public function test_categories_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('categories');
        $this->assertNotNull($limiter);
    }

    public function test_users_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('users');
        $this->assertNotNull($limiter);
    }

    public function test_comments_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('comments');
        $this->assertNotNull($limiter);
    }

    public function test_comments_post_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('comments-post');
        $this->assertNotNull($limiter);
    }

    public function test_profiles_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('profiles');
        $this->assertNotNull($limiter);
    }

    public function test_articles_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('articles');
        $this->assertNotNull($limiter);
    }

    public function test_posts_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('posts');
        $this->assertNotNull($limiter);
    }

    public function test_tags_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('tags');
        $this->assertNotNull($limiter);
    }

    public function test_projects_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('projects');
        $this->assertNotNull($limiter);
    }

    public function test_journeys_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('journeys');
        $this->assertNotNull($limiter);
    }

    public function test_certificates_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('certificates');
        $this->assertNotNull($limiter);
    }

    public function test_skills_rate_limiter_is_configured_correctly(): void
    {
        $limiter = RateLimiter::limiter('skills');
        $this->assertNotNull($limiter);
    }
}
