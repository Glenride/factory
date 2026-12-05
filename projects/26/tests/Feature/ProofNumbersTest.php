<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageContact;
use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProofNumbersTest extends TestCase
{
    use RefreshDatabase;

    protected function user(string $name = 'Maya', string $email = 'maya@example.com'): User
    {
        return User::create(['name' => $name, 'email' => $email]);
    }

    protected function publishedPage(User $user, string $title = 'I fix bikes'): Page
    {
        return Page::create([
            'user_id' => $user->id,
            'slug' => 'fix-bikes',
            'title' => $title,
            'offer' => 'Same-day bike repair.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'published',
            'published_at' => now(),
        ]);
    }

    public function test_every_view_of_a_published_page_is_counted(): void
    {
        $page = $this->publishedPage($this->user());

        $this->get('/p/fix-bikes')->assertOk();
        $this->get('/p/fix-bikes')->assertOk();

        $this->assertSame(2, PageView::where('page_id', $page->id)->count());
    }

    public function test_a_contact_form_submission_is_recorded_as_a_message(): void
    {
        $page = $this->publishedPage($this->user());

        $this->post(route('page.message', 'fix-bikes'), [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'message' => 'Are you free Tuesday?',
        ])->assertRedirect(route('page.public', 'fix-bikes'));

        $this->assertSame(1, PageContact::where('page_id', $page->id)->count());
        $this->assertDatabaseHas('am_page_contacts', [
            'page_id' => $page->id,
            'email' => 'sam@example.com',
        ]);
    }

    public function test_dashboard_counts_only_the_last_14_days(): void
    {
        $owner = $this->user('Owner', 'owner@example.com');
        $page = $this->publishedPage($owner);

        PageView::create(['page_id' => $page->id, 'viewed_at' => now()]);
        PageView::create(['page_id' => $page->id, 'viewed_at' => now()->subDays(20)]);
        PageContact::create([
            'page_id' => $page->id,
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'message' => 'Hello',
        ]);

        $rows = $this->actingAs($owner)->get('/dashboard')->assertOk()->viewData('pages');

        $this->assertSame(1, $rows->first()['views']);
        $this->assertSame(1, $rows->first()['contacts']);
    }

    public function test_another_owner_cannot_see_the_numbers(): void
    {
        $owner = $this->user('Owner', 'owner@example.com');
        $other = $this->user('Other', 'other@example.com');
        $page = $this->publishedPage($owner, 'Owner page');

        PageView::create(['page_id' => $page->id, 'viewed_at' => now()]);
        PageContact::create([
            'page_id' => $page->id,
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'message' => 'Hello',
        ]);

        $this->actingAs($other)->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Owner page');

        $this->assertSame(0, Page::where('user_id', $other->id)->count());
    }
}
