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
        ]);

        $text = $validated['text'];

        $result = $scorer->score(
            $text,
            Rule::where('type', 'banned')->pluck('word')->all(),
            Rule::where('type', 'allowed')->pluck('word')->all(),
        );

        return view('plain-check', [
            'result' => $result + ['text' => $text],
        ]);
    }
}
