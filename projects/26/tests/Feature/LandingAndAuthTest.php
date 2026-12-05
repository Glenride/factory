<?php

namespace Tests\Feature;

use App\Models\SeedPage;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LandingAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_is_plain_and_shows_the_seed_page_and_plans(): void
    {
        SeedPage::first(); // created by the migration seed

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('A web page that sounds like a person wrote it.');
        $response->assertSee('I build plain pages for makers who hate marketing');
        $response->assertSee('Build');
        $response->assertDontSee('$49');
        $response->assertDontSee('Template');
        // Redesigned landing (Dec 3, 2026): hero CTA, Plain check front
        // door, before/after example, what-you-get, new footer tagline.
        $response->assertSee('Send me your current page — free before/after');
        $response->assertSee("Check your page first. It's free.", false);
        $response->assertSee('Before — 14 buzzwords');
        $response->assertSee('After — 0 buzzwords');
        $response->assertSee('What you get');
        $response->assertSee('Plain Page in a Day — a web page that sounds like a person wrote it.');
    }

    public function test_the_299_value_pack_is_listed_on_landing_and_pricing(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Proof numbers')
            ->assertSee('Share card')
            ->assertSee('Contact routing')
            ->assertSee('30-day tweak')
            ->assertSee('Your own domain')
            ->assertSee('A web page that sounds like a person wrote it.')
            ->assertDontSee('$49');

        $this->get('/pricing')
            ->assertOk()
            ->assertSee('Proof numbers')
            ->assertSee('Share card')
            ->assertSee('Contact routing')
            ->assertSee('30-day tweak window')
            ->assertSee('A three-step guide to using your own domain')
            ->assertSee('$299')
            ->assertDontSee('$49');
    }

    public function test_public_pages_are_readable_by_guests(): void
    {
        $this->get('/pricing')->assertOk()->assertSee('$299');
        $this->get('/rules')->assertOk()->assertSee('revolutionary');
        $this->get('/login')->assertOk();
    }

    public function test_guests_are_sent_to_sign_in_for_dashboard_and_billing(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/billing')->assertRedirect('/login');
        $this->get('/pages/1')->assertRedirect('/login');
    }

    public function test_published_page_is_public_and_unpublished_page_is_not(): void
    {
        $user = \App\Models\User::create(['name' => 'Maya', 'email' => 'maya@example.com']);

        $page = \App\Models\Page::create([
            'user_id' => $user->id,
            'title' => 'Plain page',
            'status' => 'draft',
        ]);

        $this->get('/p/'.$page->slug)->assertNotFound();

        $page->update(['status' => 'published', 'slug' => 'plain-page', 'published_at' => now()]);

        $this->get('/p/plain-page')->assertOk()->assertSee('Plain page');
    }
}
