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
        config(['plainpage.openai_key' => '', 'plainpage.openrouter_key' => '']);

        $this->post('/plain-check/rewrite', ['text' => 'Our revolutionary platform will unlock growth.'])
            ->assertOk()
            ->assertSee('Rewrite is not configured yet');
    }

    public function test_rewrite_uses_openai_mini_model_first(): void
    {
        config(['plainpage.openai_key' => 'sk-test', 'plainpage.openrouter_key' => '']);
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'I fix bikes. It costs $40. Book online.']]],
            ]),
        ]);

        $this->post('/plain-check/rewrite', ['text' => 'Our revolutionary platform will unlock growth.'])
            ->assertOk()
            ->assertSee('I fix bikes. It costs $40. Book online.')
            ->assertSee('Rewritten plain — score 0');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'api.openai.com')
            && $request['model'] === 'gpt-4o-mini');
    }

    public function test_rewrite_falls_back_to_free_openrouter_models(): void
    {
        config(['plainpage.openai_key' => '', 'plainpage.openrouter_key' => 'sk-or-test']);
        Http::fake([
            'openrouter.ai/*' => Http::response([
                'choices' => [['message' => ['content' => 'I fix bikes. It costs $40. Book online.']]],
            ]),
        ]);

        $this->post('/plain-check/rewrite', ['text' => 'Our revolutionary platform will unlock growth.'])
            ->assertOk()
            ->assertSee('I fix bikes. It costs $40. Book online.');

        Http::assertSent(fn ($request) => str_contains($request->url(), 'openrouter.ai')
            && in_array('meta-llama/llama-3.3-70b-instruct:free', $request['models'] ?? [], true));
    }
}
