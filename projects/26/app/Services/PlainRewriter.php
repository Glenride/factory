<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Rewrites page copy into plain language.
 * Primary: OpenAI gpt-4o-mini (covered by OpenAI's free-token data-sharing
 * program when enabled on the account). Fallback: free OpenRouter models.
 * Fail-closed: with neither key set the app says so instead of faking it.
 */
class PlainRewriter
{
    public function configured(): bool
    {
        return filled(config('plainpage.openai_key')) || filled(config('plainpage.openrouter_key'));
    }

    /**
     * $instructions is an optional extra rule for callers that need the
     * reply in a shape (the editor sends labeled lines), so one service
     * serves both the public check and the editor.
     */
    public function rewrite(string $text, ?string $instructions = null): string
    {
        if (! $this->configured()) {
            throw new RuntimeException('Rewrite is not configured yet. Set OPENAI_API_KEY (or OPENROUTER_API_KEY) in .env.');
        }

        $system = 'Rewrite the user\'s web page copy in plain language. Rules: '
            .'say what is sold, what it costs, and how to buy it, in words a person would say out loud. '
            .'No buzzwords (revolutionary, unlock, leverage, synergy, cutting-edge, game-changing, optimize, scale, funnel, premium, solution, platform, growth, branding, conversion). '
            .'Short sentences. Keep every fact from the original; invent nothing. '
            .'Return only the rewritten copy, no preamble.';

        if (filled($instructions)) {
            $system .= ' '.$instructions;
        }

        $messages = [
            ['role' => 'system', 'content' => $system],
            ['role' => 'user', 'content' => $text],
        ];

        if (filled(config('plainpage.openai_key'))) {
            $rewritten = $this->call(
                'https://api.openai.com/v1/chat/completions',
                config('plainpage.openai_key'),
                ['model' => config('plainpage.openai_model', 'gpt-4o-mini')],
                $messages,
            );
            if ($rewritten !== null) {
                return $rewritten;
            }
        }

        if (filled(config('plainpage.openrouter_key'))) {
            $rewritten = $this->call(
                'https://openrouter.ai/api/v1/chat/completions',
                config('plainpage.openrouter_key'),
                ['models' => config('plainpage.rewrite_models')],
                $messages,
                ['HTTP-Referer' => config('app.url'), 'X-Title' => 'PlainPage'],
            );
            if ($rewritten !== null) {
                return $rewritten;
            }
        }

        throw new RuntimeException('The rewrite model returned an error. Try again in a minute.');
    }

    private function call(string $url, string $key, array $modelPayload, array $messages, array $headers = []): ?string
    {
        $response = Http::withToken($key)
            ->withHeaders($headers)
            ->timeout(90)
            ->post($url, $modelPayload + ['temperature' => 0.4, 'messages' => $messages]);

        if (! $response->successful()) {
            return null;
        }

        $rewritten = trim((string) $response->json('choices.0.message.content', ''));

        return $rewritten !== '' ? $rewritten : null;
    }
}
