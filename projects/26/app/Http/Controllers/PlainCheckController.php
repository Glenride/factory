<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlainCheckController extends Controller
{
    /**
     * Plainer replacements for the seeded buzzwords. A banned word added
     * later through the rules page falls back to the first allowed word,
     * the same suggestion the editor copy review makes.
     */
    protected const REPLACEMENTS = [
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
     * The free public Plain check: paste page text, get a buzzword score.
     * No sign-in, no account, no email. This is the front door; the fix
     * is the paid part.
     */
    public function index(): View
    {
        return view('plain-check', ['result' => null]);
    }

    /**
     * Run the check: count banned-word hits (the score), mark them in the
     * text, and list a plainer replacement for each one found.
     */
    public function check(Request $request): View
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:10000'],
        ]);

        $text = $validated['text'];
        $banned = Rule::where('type', 'banned')->pluck('word')->all();
        $allowed = Rule::where('type', 'allowed')->pluck('word')->all();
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

        // Mark the hits on the escaped text, so pasted input can never
        // inject HTML. One combined pass, longest words first, so a
        // shorter word cannot match inside a longer one.
        $highlighted = e($text);
        $words = collect($found)->pluck('word')
            ->sortByDesc(fn ($word) => mb_strlen($word))
            ->values()
            ->all();

        if ($words !== []) {
            $pattern = '/\b('.implode('|', array_map(
                fn ($word) => preg_quote($word, '/'),
                $words
            )).')\b/i';

            $highlighted = preg_replace_callback(
                $pattern,
                fn ($match) => '<mark style="background:#f6e3e1;padding:0 2px;">'.$match[1].'</mark>',
                $highlighted
            );
        }

        return view('plain-check', [
            'result' => [
                'score' => $score,
                'found' => $found,
                'highlighted' => $highlighted,
                'text' => $text,
            ],
        ]);
    }
}
