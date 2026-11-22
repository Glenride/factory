<?php

namespace App\Http\Controllers;

use App\Models\Bruise;
use App\Models\Experiment;
use App\Models\Path;
use App\Services\RuleMatcher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BruiseController
{
    /*
     * POST /bruise.
     *
     * A visitor sees the match immediately and nothing is written to the
     * database. A signed-in user's bruise, its three next moves and its
     * weekly experiment are stored, then they are shown the saved result.
     */
    public function match(Request $request): RedirectResponse|View
    {
        $validated = $request->validate([
            'bruise_input' => ['required', 'string', 'min:5', 'max:2000'],
            'job_context' => ['nullable', 'string', 'max:1000'],
        ]);

        $rule = (new RuleMatcher())->match($validated['bruise_input']);
        $moves = $rule?->next_moves_json ?? [];
        $experiment = $rule?->experiment ?? '';

        if (! $request->user()) {
            return view('bruise.result', [
                'bruise' => null,
                'rule' => $rule,
                'moves' => $moves,
                'experiment' => $experiment,
                'input' => $validated['bruise_input'],
            ]);
        }

        $bruise = Bruise::create([
            'user_id' => $request->user()->id,
            'input_text' => $validated['bruise_input'],
            'job_context' => $validated['job_context'] ?? null,
            'matched_rule_id' => $rule?->id,
        ]);

        foreach ($moves as $move) {
            Path::create([
                'bruise_id' => $bruise->id,
                'rule_id' => $rule->id,
                'move_text' => $move,
            ]);
        }

        Experiment::create([
            'bruise_id' => $bruise->id,
            'experiment_text' => $experiment,
            'due_date' => now()->addWeek(),
            'status' => 'open',
        ]);

        return redirect()->route('bruise.show', $bruise);
    }

    /*
     * GET /bruise/{bruise} - a saved bruise and its paths.
     */
    public function show(Request $request, Bruise $bruise): View
    {
        if ($bruise->user_id !== $request->user()->id) {
            abort(404);
        }

        return view('bruise.result', [
            'bruise' => $bruise,
            'rule' => $bruise->rule,
            'moves' => $bruise->paths->map(static fn (Path $path): string => $path->move_text)->all(),
            'experiment' => $bruise->experiments->first()->experiment_text ?? '',
            'input' => $bruise->input_text,
        ]);
    }
}
