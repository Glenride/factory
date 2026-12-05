<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShareCardTest extends TestCase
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

    public function test_published_page_emits_share_tags_from_its_own_headline_and_first_line(): void
    {
        $this->publishedPage();

        $this->get('/p/fix-bikes')
            ->assertOk()
            ->assertSee('<meta name="description" content="Same-day bike repair on the south side.">', false)
            ->assertSee('<meta property="og:title" content="I fix bikes in one day">', false)
            ->assertSee('<meta property="og:description" content="Same-day bike repair on the south side.">', false)
            ->assertSee('<meta property="og:image" content="'.route('page.share-card', 'fix-bikes').'">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta name="twitter:title" content="I fix bikes in one day">', false)
            ->assertSee('<meta name="twitter:image" content="'.route('page.share-card', 'fix-bikes').'">', false);
    }

    public function test_share_card_is_a_1200x630_png(): void
    {
        $this->publishedPage();

        $response = $this->get('/p/fix-bikes/share-card.png');

        $response->assertOk();
        $response->assertHeader('content-type', 'image/png');

        $image = imagecreatefromstring($response->getContent());
        $this->assertNotFalse($image);
        $this->assertSame(1200, imagesx($image));
        $this->assertSame(630, imagesy($image));
    }

    public function test_share_card_is_not_served_for_an_unpublished_page(): void
    {
        $page = $this->publishedPage();
        $page->update(['status' => 'draft']);

        $this->get('/p/fix-bikes/share-card.png')->assertNotFound();
    }
}
