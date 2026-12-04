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
}
