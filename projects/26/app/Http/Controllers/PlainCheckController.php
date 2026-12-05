<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use App\Services\PlainCheckScorer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlainCheckController extends Controller
{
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
    public function check(Request $request, PlainCheckScorer $scorer): View
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:10000'],
        ], [
            'text.required' => 'Paste your page text first.',
            'text.max' => 'That is a lot of text. Paste up to 10,000 characters.',
        ]);

        $text = $validated['text'];

        $result = $scorer->score(
            $text,
            Rule::where('type', 'banned')->pluck('word')->all(),
            Rule::where('type', 'allowed')->pluck('word')->all(),
        );

        // Relative on purpose: a share link must work on whatever host
        // the result page is served from.
        $result['shareUrl'] = route('plain-check.share', [
            'score' => $result['score'],
            'words' => implode(',', collect($result['found'])->pluck('word')->all()),
        ], false);

        return view('plain-check', [
            'result' => $result + ['text' => $text],
        ]);
    }

    /**
     * A shareable result: the score and the words found travel in the
     * URL, so a result can be sent without an account or a stored scan.
     */
    public function share(Request $request): View
    {
        $score = max(0, min(10000, (int) $request->query('score', 0)));

        $words = collect(explode(',', (string) $request->query('words', '')))
            ->map(fn ($word) => trim($word))
            ->filter()
            ->take(20)
            ->values();

        return view('plain-check-share', [
            'score' => $score,
            'words' => $words,
        ]);
    }
}
