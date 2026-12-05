<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PlainRewriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_rewrite_is_honest_when_no_key_is_set(): void
    {
        config(['plainpage.openrouter_key' => '']);

        $this->post('/plain-check/rewrite', ['text' => 'Our revolutionary platform will unlock growth.'])
            ->assertOk()
            ->assertSee('Rewrite is not configured yet');
    }

    public function test_rewrite_returns_model_text_and_its_score(): void
    {
        config(['plainpage.openrouter_key' => 'sk-or-test']);
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'choices' => [['message' => ['content' => 'I fix bikes. It costs $40. Book online.']]],
            ]),
        ]);

        $this->post('/plain-check/rewrite', ['text' => 'Our revolutionary platform will unlock growth.'])
            ->assertOk()
            ->assertSee('I fix bikes. It costs $40. Book online.')
            ->assertSee('Rewritten plain — score 0');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'openrouter.ai')
            && in_array('meta-llama/llama-3.3-70b-instruct:free', $request['models'] ?? [], true));
    }
}
