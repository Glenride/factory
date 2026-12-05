<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageRevision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EditorRewriteTest extends TestCase
{
    use RefreshDatabase;

    protected function owner(): User
    {
        return User::create(['name' => 'Maya', 'email' => 'maya@example.com']);
    }

    protected function page(User $user): Page
    {
        return Page::create([
            'user_id' => $user->id,
            'slug' => 'fix-bikes',
            'title' => 'Our revolutionary platform',
            'offer' => 'We unlock growth for your funnel.',
            'audience' => 'Small shops.',
            'why' => 'Plain words sell.',
            'proof' => 'Since 2019.',
            'cta' => 'Email me',
            'contact' => 'maya@example.com',
            'status' => 'draft',
        ]);
    }

    /**
     * The labeled reply the editor asks the model for: one label per field,
     * the same labels the page was sent with.
     */
    protected function labeledReply(): string
    {
        return implode("\n", [
            'Title: I fix bikes',
            'Offer: Same-day bike repair for $40.',
            'Who it is for: People in the neighbourhood.',
            'Why it matters: You get your bike back today.',
            'Proof: I have fixed bikes since 2019.',
            'Call to action: Email me to book.',
            'Contact: maya@example.com',
        ]);
    }

    public function test_the_owner_sees_the_rewrite_beside_the_current_fields_with_both_scores(): void
    {
        config(['plainpage.openai_key' => 'sk-test', 'plainpage.openrouter_key' => '']);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => $this->labeledReply()]]],
            ]),
        ]);

        $user = $this->owner();
        $page = $this->page($user);

        $this->actingAs($user)->post(route('pages.rewrite', $page))
            ->assertRedirect(route('pages.edit', $page));

        $rewrite = session('rewrite');
        $this->assertSame(5, $rewrite['beforeScore']);
        $this->assertSame(0, $rewrite['afterScore']);
        $this->assertCount(7, $rewrite['fields']);

        $this->actingAs($user)->get(route('pages.edit', $page))
            ->assertOk()
            ->assertSee('Our revolutionary platform')
            ->assertSee('I fix bikes')
            ->assertSee('Before — marketing words')
            ->assertSee('After — marketing words')
            ->assertSee('5')
            ->assertSee('0')
            ->assertSee('Apply accepted')
            ->assertSee('Rewrite it plain');

        // The rewrite call itself never writes the page.
        $this->assertSame('Our revolutionary platform', $page->refresh()->title);
        $this->assertSame(0, PageRevision::where('page_id', $page->id)->count());
    }

    public function test_another_owner_cannot_rewrite_the_page(): void
    {
        config(['plainpage.openai_key' => 'sk-test', 'plainpage.openrouter_key' => '']);
        Http::fake();

        $owner = $this->owner();
        $other = User::create(['name' => 'Other', 'email' => 'other@example.com']);
        $page = $this->page($owner);

        $this->actingAs($other)->post(route('pages.rewrite', $page))->assertNotFound();

        Http::assertNothingSent();
        $this->assertSame('Our revolutionary platform', $page->refresh()->title);
    }

    public function test_applying_saves_a_revision_and_updates_only_accepted_fields(): void
    {
        $user = $this->owner();
        $page = $this->page($user);

        $this->actingAs($user)->post(route('pages.rewrite.apply', $page), [
            'accepted' => ['title', 'offer'],
            'values' => [
                'title' => 'I fix bikes',
                'offer' => 'Same-day bike repair for $40.',
                'audience' => 'Neighbourhood riders.',
            ],
        ])->assertRedirect(route('pages.edit', $page));

        $page->refresh();
        $this->assertSame('I fix bikes', $page->title);
        $this->assertSame('Same-day bike repair for $40.', $page->offer);
        // Not accepted: untouched, even though a new value was posted.
        $this->assertSame('Small shops.', $page->audience);
        $this->assertSame('Email me', $page->cta);
        $this->assertSame(1, PageRevision::where('page_id', $page->id)->count());

        $revision = PageRevision::where('page_id', $page->id)->first();
        $this->assertSame('I fix bikes', $revision->title);
        $this->assertSame('Small shops.', $revision->audience);
    }

    public function test_without_a_key_the_editor_says_so_and_nothing_changes(): void
    {
        config(['plainpage.openai_key' => '', 'plainpage.openrouter_key' => '']);
        Http::fake();

        $user = $this->owner();
        $page = $this->page($user);

        $this->actingAs($user)->post(route('pages.rewrite', $page))
            ->assertRedirect(route('pages.edit', $page))
            ->assertSessionHas('error', 'Rewrite is not configured yet.');

        $this->actingAs($user)->get(route('pages.edit', $page))
            ->assertOk()
            ->assertSee('Rewrite is not configured yet.')
            ->assertSee('disabled', false);

        Http::assertNothingSent();
        $this->assertSame('Our revolutionary platform', $page->refresh()->title);
        $this->assertSame(0, PageRevision::where('page_id', $page->id)->count());
    }

    public function test_a_malformed_reply_becomes_one_raw_block_and_leaves_the_page_alone(): void
    {
        config(['plainpage.openai_key' => 'sk-test', 'plainpage.openrouter_key' => '']);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Here is a much plainer version of the page.']]],
            ]),
        ]);

        $user = $this->owner();
        $page = $this->page($user);

        $this->actingAs($user)->post(route('pages.rewrite', $page))
            ->assertRedirect(route('pages.edit', $page));

        $rewrite = session('rewrite');
        $this->assertSame([], $rewrite['fields']);
        $this->assertSame('Here is a much plainer version of the page.', $rewrite['raw']);
        $this->assertStringContainsString('did not return the labeled format', $rewrite['note']);

        $this->actingAs($user)->get(route('pages.edit', $page))
            ->assertOk()
            ->assertSee('Here is a much plainer version of the page.')
            ->assertSee('did not return the labeled format')
            ->assertDontSee('Apply accepted');

        $this->assertSame('Our revolutionary platform', $page->refresh()->title);
        $this->assertSame(0, PageRevision::where('page_id', $page->id)->count());
    }
}
