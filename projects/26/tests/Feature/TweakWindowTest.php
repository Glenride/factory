<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageTweak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TweakWindowTest extends TestCase
{
    use RefreshDatabase;

    protected function owner(): User
    {
        return User::create(['name' => 'Maya', 'email' => 'maya@example.com']);
    }

    protected function publishedPage(User $user, ?Carbon $tweakUntil = null): Page
    {
        return Page::create([
            'user_id' => $user->id,
            'slug' => 'fix-bikes',
            'title' => 'I fix bikes',
            'offer' => 'Same-day bike repair.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'published',
            'published_at' => now(),
            'tweak_until' => $tweakUntil ?? now()->addDays(30),
        ]);
    }

    public function test_publishing_starts_a_30_day_tweak_window(): void
    {
        $user = $this->owner();
        $page = Page::create([
            'user_id' => $user->id,
            'title' => 'I fix bikes',
            'offer' => 'Same-day bike repair.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'draft',
        ]);

        $this->actingAs($user)->post(route('pages.publish', $page), [
            'title' => 'I fix bikes',
            'offer' => 'Same-day bike repair.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
        ]);

        $until = $page->refresh()->tweak_until;
        $this->assertNotNull($until);
        $this->assertTrue($until->between(now()->addDays(29), now()->addDays(31)));
    }

    public function test_one_tweak_request_is_allowed_inside_the_window(): void
    {
        $user = $this->owner();
        $page = $this->publishedPage($user, now()->addDays(10));

        $this->actingAs($user)->post(route('pages.tweak', $page), [
            'body' => 'Change the price to $250.',
        ])->assertRedirect(route('dashboard'))->assertSessionHas('status');

        $this->assertSame(1, PageTweak::where('page_id', $page->id)->count());
    }

    public function test_a_second_request_is_blocked(): void
    {
        $user = $this->owner();
        $page = $this->publishedPage($user);

        $this->actingAs($user)->post(route('pages.tweak', $page), ['body' => 'First.']);
        $this->actingAs($user)->post(route('pages.tweak', $page), ['body' => 'Second.'])
            ->assertSessionHas('error');

        $this->assertSame(1, PageTweak::where('page_id', $page->id)->count());
    }

    public function test_requests_are_blocked_after_the_window(): void
    {
        $user = $this->owner();
        $page = $this->publishedPage($user, now()->subDay());

        $this->actingAs($user)->post(route('pages.tweak', $page), ['body' => 'Too late.'])
            ->assertSessionHas('error');

        $this->assertSame(0, PageTweak::where('page_id', $page->id)->count());
    }

    public function test_the_dashboard_hides_the_button_after_the_window_and_after_one_request(): void
    {
        $user = $this->owner();
        $open = $this->publishedPage($user);
        $expired = Page::create([
            'user_id' => $user->id,
            'slug' => 'old-page',
            'title' => 'An old page',
            'offer' => 'Something.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'published',
            'published_at' => now()->subDays(60),
            'tweak_until' => now()->subDays(30),
        ]);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Request a tweak')
            ->assertSee('An old page')
            ->assertSee('Tweak window closed.');

        PageTweak::create(['page_id' => $open->id, 'body' => 'Change the price.']);

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Request a tweak')
            ->assertSee('This page has used its one request.');
    }

    public function test_another_owner_cannot_request_a_tweak(): void
    {
        $owner = $this->owner();
        $other = User::create(['name' => 'Other', 'email' => 'other@example.com']);
        $page = $this->publishedPage($owner);

        $this->actingAs($other)->post(route('pages.tweak', $page), ['body' => 'Mine now.'])
            ->assertNotFound();

        $this->assertSame(0, PageTweak::count());
    }
}
