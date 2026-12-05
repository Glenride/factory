<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Page;
use App\Models\PageContact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactRoutingTest extends TestCase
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

    public function test_a_submission_is_stored_and_emailed_to_the_owner_only(): void
    {
        Mail::fake();
        $page = $this->publishedPage();

        $this->post(route('page.message', 'fix-bikes'), [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'message' => 'Are you free Tuesday?',
        ])->assertRedirect(route('page.public', 'fix-bikes'));

        $this->assertSame(1, PageContact::where('page_id', $page->id)->count());

        $sent = Mail::sent(ContactMessageReceived::class);
        $this->assertCount(1, $sent);

        $mail = $sent->first();
        $this->assertTrue($mail->hasTo('maya@example.com'));
        $this->assertFalse($mail->hasTo('sam@example.com'));
        $this->assertTrue($mail->page->is($page));
    }

    public function test_a_submission_without_an_email_is_not_stored_or_sent(): void
    {
        Mail::fake();
        $page = $this->publishedPage();

        $this->post(route('page.message', 'fix-bikes'), [
            'name' => 'Sam',
            'email' => 'not-an-email',
            'message' => 'Hello',
        ])->assertSessionHasErrors(['email']);

        $this->assertSame(0, PageContact::where('page_id', $page->id)->count());
        Mail::assertNothingSent();
    }
}
