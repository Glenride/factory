<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * What has to hold when the app runs on a public https domain behind the
 * Cloudflare tunnel: a health probe, and share tags rooted at APP_URL.
 */
class PublicReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function publishedPage(): Page
    {
        $user = User::create(['name' => 'Maya', 'email' => 'maya@example.com']);

        return Page::create([
            'user_id' => $user->id,
            'slug' => 'fix-bikes',
            'title' => 'I fix bikes in one day',
            'offer' => 'Same-day bike repair on the south side.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function test_health_returns_ok_json(): void
    {
        $this->get('/health')
            ->assertOk()
            ->assertJson(['ok' => true]);
    }

    public function test_published_page_share_tags_use_the_public_app_url_behind_a_proxy(): void
    {
        config(['app.url' => 'https://plainpage.yourdomain.com']);

        $this->publishedPage();

        $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'plainpage.yourdomain.com',
        ])->get('/p/fix-bikes')
            ->assertOk()
            ->assertSee('<meta property="og:url" content="https://plainpage.yourdomain.com/p/fix-bikes">', false)
            ->assertSee('<meta property="og:image" content="https://plainpage.yourdomain.com/p/fix-bikes/share-card.png">', false)
            ->assertSee('<meta name="twitter:image" content="https://plainpage.yourdomain.com/p/fix-bikes/share-card.png">', false);
    }

    public function test_share_card_png_serves_behind_a_proxy(): void
    {
        $this->publishedPage();

        $response = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'plainpage.yourdomain.com',
        ])->get('/p/fix-bikes/share-card.png');

        $response->assertOk();
        $response->assertHeader('content-type', 'image/png');
    }
}
