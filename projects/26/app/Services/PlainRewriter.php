<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Rewrites page copy into plain language with an API model (OpenAI).
 * Fail-closed: without OPENAI_API_KEY the app says so instead of faking it.
 */
class PlainRewriter
{
    public function configured(): bool
    {
        return filled(config('plainpage.openai_key'));
    }

    public function rewrite(string $text): string
    {
        if (! $this->configured()) {
            throw new RuntimeException('Rewrite is not configured yet. Set OPENAI_API_KEY in .env.');
        }

        $response = Http::withToken(config('plainpage.openai_key'))
            ->timeout(60)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('plainpage.openai_model', 'gpt-4o-mini'),
                'temperature' => 0.4,
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Rewrite the user\'s web page copy in plain language. Rules: '
                            .'say what is sold, what it costs, and how to buy it, in words a person would say out loud. '
                            .'No buzzwords (revolutionary, unlock, leverage, synergy, cutting-edge, game-changing, optimize, scale, funnel, premium, solution, platform, growth, branding, conversion). '
                            .'Short sentences. Keep every fact from the original; invent nothing. '
                            .'Return only the rewritten copy, no preamble.',
                    ],
                    ['role' => 'user', 'content' => $text],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('The rewrite model returned an error. Try again in a minute.');
        }

        $rewritten = trim((string) $response->json('choices.0.message.content', ''));
        if ($rewritten === '') {
            throw new RuntimeException('The rewrite model returned nothing. Try again.');
        }

        return $rewritten;
    }
}
