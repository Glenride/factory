<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Rewrites page copy into plain language with a free OpenRouter model.
 * Fail-closed: without OPENROUTER_API_KEY the app says so instead of
 * faking it. Free models are rate-limited upstream; a fallback list is
 * sent so one busy model does not kill the rewrite.
 */
class PlainRewriter
{
    public function configured(): bool
    {
        return filled(config('plainpage.openrouter_key'));
    }

    public function rewrite(string $text): string
    {
        if (! $this->configured()) {
            throw new RuntimeException('Rewrite is not configured yet. Set OPENROUTER_API_KEY in .env (free key at openrouter.ai/keys).');
        }

        $response = Http::withToken(config('plainpage.openrouter_key'))
            ->withHeaders([
                'HTTP-Referer' => config('app.url'),
                'X-Title' => 'PlainPage',
            ])
            ->timeout(90)
            ->post('https://openrouter.ai/api/v1/chat/completions', [
                'models' => config('plainpage.rewrite_models'),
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
