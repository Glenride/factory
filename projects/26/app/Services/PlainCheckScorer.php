<?php

namespace App\Services;

/**
 * The banned-word scorer behind the public Plain check and the editor's
 * copy review. One implementation, one replacement map: the Plain check
 * must never grow a second word list.
 */
class PlainCheckScorer
{
    /**
     * Plainer replacements for the seeded buzzwords. A banned word added
     * later through the rules page falls back to the first allowed word,
     * the same suggestion the editor copy review makes.
     */
    public const REPLACEMENTS = [
        'revolutionary' => 'new',
        'game-changing' => 'new',
        'unlock' => 'get',
        'scale' => 'grow',
        'optimize' => 'improve',
        'ai-powered' => 'say what it does',
        'platform' => 'tool',
        'solution' => 'fix',
        'funnel' => 'path to contact you',
        'growth' => 'more customers',
        'conversion' => 'replies',
        'branding' => 'name',
        'premium' => 'say the price',
        'cutting-edge' => 'new',
    ];

    /**
     * Score a block of text: count banned-word hits, list a plainer
     * replacement for each word found, and mark the hits in the text.
     *
     * @param  array<int, string>  $banned
     * @param  array<int, string>  $allowed
     * @return array{score:int, found:array<int, array{word:string, count:int, replacement:string}>, highlighted:string}
     */
    public function score(string $text, array $banned, array $allowed = []): array
    {
        $fallback = $allowed[0] ?? 'plain';

        $found = [];
        $score = 0;

        foreach ($banned as $word) {
            $count = preg_match_all('/\b'.preg_quote($word, '/').'\b/i', $text);

            if ($count > 0) {
                $found[] = [
                    'word' => $word,
                    'count' => $count,
                    'replacement' => self::REPLACEMENTS[mb_strtolower($word)] ?? $fallback,
                ];
                $score += $count;
            }
        }

        return [
            'score' => $score,
            'found' => $found,
            'highlighted' => $this->highlight($text, $found),
        ];
    }

    /**
     * Mark the hits on the escaped text, so pasted input can never inject
     * HTML. One combined pass, longest words first, so a shorter word
     * cannot match inside a longer one.
     *
     * @param  array<int, array{word:string, count:int, replacement:string}>  $found
     */
    protected function highlight(string $text, array $found): string
    {
        $highlighted = e($text);

        $words = collect($found)->pluck('word')
            ->sortByDesc(fn ($word) => mb_strlen($word))
            ->values()
            ->all();

        if ($words === []) {
            return $highlighted;
        }

        $pattern = '/\b('.implode('|', array_map(
            fn ($word) => preg_quote($word, '/'),
            $words
        )).')\b/i';

        return preg_replace_callback(
            $pattern,
            fn ($match) => '<mark style="background:#f6e3e1;padding:0 2px;">'.$match[1].'</mark>',
            $highlighted
        );
    }
}
