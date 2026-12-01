<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\ClaimEvent;
use App\Models\League;
use App\Models\Point;
use App\Models\Resolution;
use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimController extends Controller
{
    /**
     * Claim composer: the leagues this user may write to, with the league
     * already selected (their paid league if they have one).
     */
    public function create(Request $request): View
    {
        return view('claims.create', [
            'leagues' => $this->writableLeagues($request->user()),
            'selected' => $request->query('league') ?? $request->user()->activeLeague()?->slug,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'league' => ['required', 'string', 'max:100'],
            'claim_text' => ['required', 'string', 'max:2000'],
            'stake_points' => ['required', 'integer', 'min:0', 'max:10000'],
            'deadline' => ['required', 'date'],
            'verification_method' => ['required', 'string', 'max:255'],
            'evidence_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $league = League::where('slug', $validated['league'])->first();

        if (! $league) {
            return redirect()->route('claims.create')
                ->with('error', 'That league does not exist. Pick one from the list.');
        }

        if (! $league->canPost($user->workos_id)) {
            return redirect()->route('claims.create')
                ->with('error', 'This league is read-only. Subscribe to a Community League to post claims.');
        }

        $claim = Claim::create([
            'league_id' => $league->id,
            'claim_text' => $validated['claim_text'],
            'claimant_workos_id' => $user->workos_id,
            'stake_points' => $validated['stake_points'],
            'deadline' => $validated['deadline'],
            'verification_method' => $validated['verification_method'],
            'evidence_note' => $validated['evidence_note'] ?? null,
            'status' => 'pending',
        ]);

        ClaimEvent::record($claim, 'created', $user->workos_id);

        return redirect()->route('claims.show', $claim)
            ->with('status', 'Claim posted. It stays pending until a league member resolves it.');
    }

    public function show(Request $request, Claim $claim): View
    {
        $league = $claim->league;
        $user = $request->user();

        if (! $league->isPublic() && (! $user || ! $league->canRead($user->workos_id))) {
            abort(403, 'Only members of this league can view its claims.');
        }

        return view('claims.show', [
            'claim' => $claim,
            'rules' => Rule::ordered(),
            'canResolve' => $user && $league->canManage($user->workos_id),
            'canEdit' => $user && $user->workos_id === $claim->claimant_workos_id,
            'canDelete' => $user && ($user->workos_id === $claim->claimant_workos_id || $league->isOwner($user->workos_id)),
            'canViewLeague' => $user && ($league->isMember($user->workos_id) || $league->isOwner($user->workos_id)),
        ]);
    }

    public function edit(Request $request, Claim $claim): View
    {
        $this->assertClaimant($request, $claim);

        return view('claims.edit', [
            'claim' => $claim,
            'leagues' => $this->writableLeagues($request->user()),
        ]);
    }

    public function update(Request $request, Claim $claim): RedirectResponse
    {
        $this->assertClaimant($request, $claim);

        $validated = $request->validate([
            'league' => ['required', 'string', 'max:100'],
            'claim_text' => ['required', 'string', 'max:2000'],
            'stake_points' => ['required', 'integer', 'min:0', 'max:10000'],
            'deadline' => ['required', 'date'],
            'verification_method' => ['required', 'string', 'max:255'],
            'evidence_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $league = League::where('slug', $validated['league'])->first();

        if (! $league || ! $league->canPost($request->user()->workos_id)) {
            return redirect()->route('claims.show', $claim)
                ->with('error', 'That league is not writable by you.');
        }

        $claim->update([
            'league_id' => $league->id,
            'claim_text' => $validated['claim_text'],
            'stake_points' => $validated['stake_points'],
            'deadline' => $validated['deadline'],
            'verification_method' => $validated['verification_method'],
            'evidence_note' => $validated['evidence_note'] ?? null,
        ]);

        ClaimEvent::record($claim, 'updated', $request->user()->workos_id);

        return redirect()->route('claims.show', $claim)
            ->with('status', 'Claim updated.');
    }

    /**
     * Resolve a claim: record the outcome, apply the league's scoring rule,
     * and update the leaderboard. The latest outcome wins: resolving a claim
     * that already has a resolution reverses the previous outcome's points
     * before the new outcome's points apply, so one claim moves the ledger
     * once, by its current outcome.
     */
    public function resolve(Request $request, Claim $claim): RedirectResponse
    {
        $user = $request->user();
        $league = $claim->league;

        if (! $league->canManage($user->workos_id)) {
            abort(403, 'Only league owners and members can resolve claims.');
        }

        $validated = $request->validate([
            'outcome' => ['required', 'string', 'in:correct,false,pending,unresolved'],
            'evidence_url' => ['nullable', 'string', 'max:500'],
        ]);

        $previous = $claim->latestResolution();

        if ($previous) {
            $previousRule = Rule::forOutcome($previous->outcome);

            if ($previousRule) {
                Point::addPoints($claim->claimant_workos_id, $league->id, -$previousRule->points);
            }
        }

        Resolution::create([
            'claim_id' => $claim->id,
            'outcome' => $validated['outcome'],
            'evidence_url' => $validated['evidence_url'] ?? null,
            'resolved_at' => now(),
        ]);

        $claim->status = $validated['outcome'];
        $claim->save();

        $rule = Rule::forOutcome($validated['outcome']);

        if ($rule) {
            Point::addPoints($claim->claimant_workos_id, $league->id, $rule->points);
        }

        ClaimEvent::record($claim, 'resolved', $user->workos_id);

        return redirect()->route('claims.show', $claim)
            ->with('status', 'Resolved as '.$validated['outcome'].'. Leaderboard updated.');
    }

    public function destroy(Request $request, Claim $claim): RedirectResponse
    {
        $user = $request->user();
        $league = $claim->league;

        if ($user->workos_id !== $claim->claimant_workos_id && ! $league->isOwner($user->workos_id)) {
            abort(403, 'Only the claimant or the league owner can delete a claim.');
        }

        $claim->delete();
        ClaimEvent::record($claim, 'deleted', $user->workos_id);

        return redirect()->route('leaderboard')
            ->with('status', 'Claim removed from the ledger.');
    }

    protected function assertClaimant(Request $request, Claim $claim): void
    {
        if ($request->user()->workos_id !== $claim->claimant_workos_id) {
            abort(403, 'Only the claimant can edit this claim.');
        }
    }

    protected function writableLeagues($user)
    {
        $ownedIds = $user->ownedLeagues()->where('status', '!=', 'public')->pluck('id');
        $memberIds = $user->memberships()->pluck('league_id');

        return League::where('status', 'public')
            ->orWhereIn('id', $ownedIds->merge($memberIds))
            ->orderBy('status', 'desc')
            ->get();
    }
}
