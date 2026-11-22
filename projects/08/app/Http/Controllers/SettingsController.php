<?php

namespace App\Http\Controllers;

use App\Models\Bruise;
use App\Models\Experiment;
use App\Models\Path;
use App\Models\Review;
use App\Models\Sprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController
{
    /*
     * Account settings: the WorkOS profile (read-only), the plan status, the
     * saved bruises, export and delete.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        return view('settings', [
            'user' => $user,
            'bruises' => Bruise::query()->where('user_id', $user->id)->orderBy('id', 'desc')->get(),
        ]);
    }

    /*
     * Update the display name. Email and password live in WorkOS.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update($validated);

        return redirect()->route('settings')->with('status', 'Account updated.');
    }

    /*
     * GET /settings/export - this account's data as JSON, straight out of the
     * shared database tables.
     */
    public function export(Request $request): JsonResponse
    {
        $user = $request->user();

        $bruises = Bruise::query()->where('user_id', $user->id)->orderBy('id')->get();

        return response()->json([
            'account' => [
                'email' => $user->email,
                'name' => $user->name,
                'plan' => $user->plan,
                'workos_id' => $user->workos_id,
            ],
            'bruises' => $bruises->map(static fn (Bruise $bruise): array => [
                'id' => $bruise->id,
                'input_text' => $bruise->input_text,
                'job_context' => $bruise->job_context,
                'matched_rule_id' => $bruise->matched_rule_id,
                'created_at' => $bruise->created_at->toIso8601String(),
                'paths' => $bruise->paths->map(static fn (Path $path): string => $path->move_text)->all(),
                'experiments' => $bruise->experiments->map(static fn (Experiment $experiment): string => $experiment->experiment_text)->all(),
            ])->all(),
            'sprints' => Sprint::query()->where('user_id', $user->id)->orderBy('id')->get()
                ->map(static fn (Sprint $sprint): array => [
                    'id' => $sprint->id,
                    'chosen_path' => $sprint->chosen_path,
                    'decision_brief' => $sprint->decision_brief,
                    'evidence' => $sprint->evidence,
                    'weekly_experiment' => $sprint->weekly_experiment,
                    'due_date' => $sprint->due_date ? $sprint->due_date->toIso8601String() : null,
                    'status' => $sprint->status,
                ])->all(),
            'reviews' => Review::query()->where('user_id', $user->id)->orderBy('id')->get()
                ->map(static fn (Review $review): array => [
                    'id' => $review->id,
                    'slot_at' => $review->slot?->slot_at?->toIso8601String(),
                    'status' => $review->status,
                ])->all(),
        ]);
    }

    /*
     * DELETE /settings/delete - remove this account and everything stored for
     * it in the shared database.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        Review::query()->where('user_id', $user->id)->delete();
        Sprint::query()->where('user_id', $user->id)->delete();

        foreach (Bruise::query()->where('user_id', $user->id)->get() as $bruise) {
            Path::query()->where('bruise_id', $bruise->id)->delete();
            Experiment::query()->where('bruise_id', $bruise->id)->delete();
            $bruise->delete();
        }

        $user->delete();

        return redirect()->route('home')->with('status', 'Account and saved bruises deleted.');
    }
}
