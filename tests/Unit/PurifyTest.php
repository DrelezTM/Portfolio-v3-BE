<?php

namespace Tests\Unit;

use Stevebauman\Purify\Facades\Purify;
use Tests\TestCase;

class PurifyTest extends TestCase
{
    public function test_purify_preserves_code_blocks_and_language_classes(): void
    {
        $html = '<p>Hello</p><pre><code class="language-php">echo "hi";</code></pre><hr>';
        $cleaned = Purify::clean($html);

        $this->assertStringContainsString('<pre><code class="language-php">echo "hi";</code></pre>', $cleaned);
        $this->assertStringContainsString('<hr', $cleaned);
    }

    public function test_purify_strips_dangerous_scripts_and_event_handlers(): void
    {
        $dirty = '<p>Safe</p><script>alert("xss")</script><img src="https://example.com/a.png" onerror="alert(1)" alt="img">';
        $cleaned = Purify::clean($dirty);

        $this->assertStringContainsString('<p>Safe</p>', $cleaned);
        $this->assertStringNotContainsString('<script>', $cleaned);
        $this->assertStringNotContainsString('onerror', $cleaned);
    }
}
