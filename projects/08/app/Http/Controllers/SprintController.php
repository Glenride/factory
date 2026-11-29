<?php

namespace App\Http\Controllers;

use App\Models\Bruise;
use App\Models\Sprint;
use App\Services\SprintPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SprintController
{
    /*
     * GET /sprint - the sprint worksheet area. It is a paid feature: a free
     * account is sent to the billing page with the reason spelled out.
     */
    public function index(Request $request): RedirectResponse|View
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
        }

        return view('sprints.index', [
            'sprints' => Sprint::query()
                ->where('user_id', $request->user()->id)
                ->orderBy('id', 'desc')
                ->get(),
            'bruises' => Bruise::query()
                ->where('user_id', $request->user()->id)
                ->orderBy('id', 'desc')
                ->get(),
        ]);
    }

    /*
     * POST /sprint - start a worksheet from a saved bruise and one chosen path.
     */
    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
        }

        $validated = $request->validate([
            'bruise_id' => ['nullable', 'integer'],
            'chosen_path' => ['required', 'string', 'max:500'],
        ]);

        $bruise = ($validated['bruise_id'] ?? null)
            ? Bruise::query()->where('user_id', $request->user()->id)->find((int) $validated['bruise_id'])
            : null;

        $sprint = Sprint::create([
            'user_id' => $request->user()->id,
            'bruise_id' => $bruise?->id,
            'chosen_path' => $validated['chosen_path'],
            'status' => 'draft',
        ]);

        return redirect()->route('sprint.show', $sprint)
            ->with('status', 'Sprint worksheet started.');
    }

    public function show(Request $request, Sprint $sprint): RedirectResponse|View
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
        }

        $this->authorizeSprint($request, $sprint);

        return view('sprints.show', ['sprint' => $sprint]);
    }

    /*
     * PATCH /sprint/{sprint} - fill in the decision brief, evidence and the
     * weekly experiment.
     */
    public function update(Request $request, Sprint $sprint): RedirectResponse
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
        }

        $this->authorizeSprint($request, $sprint);

        $validated = $request->validate([
            'chosen_path' => ['required', 'string', 'max:500'],
            'decision_brief' => ['required', 'string', 'min:10', 'max:2000'],
            'evidence' => ['nullable', 'string', 'max:2000'],
            'weekly_experiment' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['nullable', 'date'],
        ]);

        $sprint->update($validated);

        return redirect()->route('sprint.show', $sprint)
            ->with('status', 'Worksheet saved.');
    }

    /*
     * POST /sprint/{sprint}/submit - the worksheet is finished and ready for
     * a review.
     */
    public function submit(Request $request, Sprint $sprint): RedirectResponse
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'The sprint worksheet is part of the Sprint plan. Subscribe to unlock it.');
        }

        $this->authorizeSprint($request, $sprint);

        if (mb_strlen(trim((string) $sprint->decision_brief)) < 10) {
            return redirect()->route('sprint.show', $sprint)
                ->with('error', 'Write the decision brief before submitting the sprint.');
        }

        $sprint->update(['status' => 'submitted']);

        return redirect()->route('reviews.index')
            ->with('status', 'Sprint submitted. Book a review slot for it.');
    }

    /*
     * GET /sprint/{sprint}/pdf - the export the paid plan is for.
     */
    public function pdf(Request $request, Sprint $sprint): RedirectResponse|Response
    {
        if (! $request->user()->hasPaidAccess()) {
            return redirect()->route('billing')
                ->with('error', 'PDF export is part of the Sprint plan. Subscribe to unlock it.');
        }

        $this->authorizeSprint($request, $sprint);

        try {
            $pdf = (new SprintPdf())->render($sprint);
        } catch (\Throwable $e) {
            return redirect()->route('sprint.show', $sprint)
                ->with('error', 'PDF export failed: '.$e->getMessage());
        }

        return new Response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="sprint-'.$sprint->id.'.pdf"',
        ]);
    }

    private function authorizeSprint(Request $request, Sprint $sprint): void
    {
        if ($sprint->user_id !== $request->user()->id) {
            abort(404);
        }
    }
}
