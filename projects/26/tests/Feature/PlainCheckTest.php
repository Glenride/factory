<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PlainCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_plain_check_is_public_and_needs_no_sign_in(): void
    {
        $this->get('/plain-check')->assertOk()->assertSee('Plain check');
    }

    public function test_plain_check_scores_and_marks_buzzwords(): void
    {
        $response = $this->post('/plain-check', [
            'text' => 'Our revolutionary platform will unlock growth. A premium solution to optimize your funnel.',
        ]);

        $response->assertOk();
        $response->assertSee('8 buzzwords');
        $response->assertSee('<mark', false);
        $response->assertSee('revolutionary');
        $response->assertSee('say: new');
        // Redesigned result (Dec 3, 2026): big score + fix-it call to action.
        $response->assertSee('Your page scored 8 buzzwords.');
        $response->assertSee('Want me to fix it? $299, live in a day.');
    }

    public function test_plain_check_clean_text_scores_zero(): void
    {
        $this->post('/plain-check', ['text' => 'I fix roofs. It costs $400. Email me.'])
            ->assertOk()
            ->assertSee('0 buzzwords');
    }

    public function test_empty_text_is_rejected_with_a_clear_message(): void
    {
        $this->post('/plain-check', ['text' => ''])
            ->assertSessionHasErrors(['text' => 'Paste your page text first.']);
    }

    public function test_very_long_text_is_rejected_with_a_clear_message(): void
    {
        $this->post('/plain-check', ['text' => str_repeat('a', 10001)])
            ->assertSessionHasErrors(['text' => 'That is a lot of text. Paste up to 10,000 characters.']);
    }

    public function test_long_text_within_the_limit_is_accepted(): void
    {
        $text = str_repeat('I fix roofs. ', 700);

        $this->post('/plain-check', ['text' => $text])
            ->assertOk()
            ->assertSee('0 buzzwords');
    }

    public function test_a_result_carries_a_copyable_summary_and_share_link(): void
    {
        $this->post('/plain-check', ['text' => 'Our growth platform.'])
            ->assertOk()
            ->assertSee('Share your score')
            ->assertSee('plain-check/share', false)
            ->assertSee('My page scored 2 buzzwords.', false);
    }

    public function test_the_share_page_renders_the_score_and_words(): void
    {
        $this->get(route('plain-check.share', ['score' => 9, 'words' => 'growth,unlock']))
            ->assertOk()
            ->assertSee('My page scored 9 buzzwords.')
            ->assertSee('growth')
            ->assertSee('unlock');
    }

    public function test_the_share_page_handles_a_clean_or_bogus_result(): void
    {
        $this->get(route('plain-check.share'))
            ->assertOk()
            ->assertSee('No buzzwords found.');

        $this->get('/plain-check/share?score=-4&words='.str_repeat('a,', 40))
            ->assertOk()
            ->assertSee('My page scored 0 buzzwords.');
    }
}
