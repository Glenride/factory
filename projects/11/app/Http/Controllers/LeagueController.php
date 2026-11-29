<?php

namespace App\Http\Controllers;

use App\Models\League;
use App\Models\Member;
use App\Models\Report;
use App\Models\Rule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LeagueController extends Controller
{
    /**
     * League settings: rename, invite/remove members, edit scoring rules,
     * and export the monthly resolution report.
     */
    public function show(Request $request, League $league): View
    {
        $this->assertReader($request, $league);

        return view('leagues.show', [
            'league' => $league,
            'members' => $league->members()->orderBy('joined_at')->get(),
            'rules' => Rule::ordered(),
            'reports' => $league->reports()->orderBy('period_start', 'desc')->get(),
            'subscriptions' => $league->subscriptions()->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function update(Request $request, League $league): RedirectResponse
    {
        $this->assertOwner($request, $league);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $league->update([
            'name' => $validated['name'],
            'slug' => League::makeSlug($validated['name']),
        ]);

        return redirect()->route('leagues.show', $league)
            ->with('status', 'League renamed.');
    }

    public function invite(Request $request, League $league): RedirectResponse
    {
        $this->assertOwner($request, $league);

        $validated = $request->validate([
            'email' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'in:owner,member'],
        ]);

        $invitee = User::where('email', $validated['email'])->first();

        if (! $invitee) {
            return redirect()->route('leagues.show', $league)
                ->with('error', 'No account with that email yet. They need to sign in with WorkOS first, then invite them again.');
        }

        Member::updateOrCreate(
            ['league_id' => $league->id, 'workos_id' => $invitee->workos_id],
            ['role' => $validated['role'], 'joined_at' => now()],
        );

        return redirect()->route('leagues.show', $league)
            ->with('status', $invitee->display_name.' joined the league.');
    }

    public function remove(Request $request, League $league): RedirectResponse
    {
        $this->assertOwner($request, $league);

        $validated = $request->validate(['workos_id' => ['required', 'string']]);

        $member = Member::where('league_id', $league->id)
            ->where('workos_id', $validated['workos_id'])
            ->first();

        if (! $member) {
            return redirect()->route('leagues.show', $league)
                ->with('error', 'That member is not in this league.');
        }

        if ($league->owner_workos_id === $member->workos_id) {
            return redirect()->route('leagues.show', $league)
                ->with('error', 'The league owner cannot be removed.');
        }

        $member->delete();

        return redirect()->route('leagues.show', $league)
            ->with('status', 'Member removed. Their league access is revoked.');
    }

    /**
     * Rule editor: one points value per outcome (Correct, False, Pending,
     * Unresolved) — the numbers the leaderboard is computed from.
     */
    public function updateRules(Request $request, League $league): RedirectResponse
    {
        $this->assertOwner($request, $league);

        $validated = $request->validate([
            'points' => ['required', 'array'],
            'points.*' => ['integer', 'min:-1000', 'max:1000'],
        ]);

        foreach (Rule::outcomes() as $outcome) {
            if (isset($validated['points'][$outcome])) {
                Rule::updateOrCreate(
                    ['outcome' => $outcome],
                    ['points' => (int) $validated['points'][$outcome]],
                );
            }
        }

        return redirect()->route('leagues.show', $league)
            ->with('status', 'Scoring rules updated.');
    }

    /**
     * Monthly resolution report: stores the period in skin_reports and returns
     * the CSV built from skin_claims and skin_resolutions.
     */
    public function report(Request $request, League $league): Response
    {
        $this->assertReader($request, $league);

        $periodStart = $request->query('period_start')
            ? $request->query('period_start')
            : now()->startOfMonth()->toDateString();
        $periodEnd = $request->query('period_end')
            ? $request->query('period_end')
            : now()->endOfMonth()->toDateString();

        $rows = $league->claims()
            ->whereNull('deleted_at')
            ->where('created_at', '>=', $periodStart)
            ->where('created_at', '<=', $periodEnd)
            ->orderBy('created_at')
            ->get();

        $report = Report::create([
            'league_id' => $league->id,
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'csv_url' => '',
        ]);

        $report->csv_url = route('leagues.report.csv', [$league->slug, $report->id]);
        $report->save();

        return $this->csv($this->buildReportCsv($league, $rows));
    }

    public function reportCsv(Request $request, League $league, int $reportId): Response
    {
        $this->assertReader($request, $league);

        $report = $league->reports()->where('id', $reportId)->first();

        if (! $report) {
            abort(404, 'That report was not saved for this league.');
        }

        $rows = $league->claims()
            ->whereNull('deleted_at')
            ->where('created_at', '>=', $report->period_start->toDateString())
            ->where('created_at', '<=', $report->period_end->toDateString())
            ->orderBy('created_at')
            ->get();

        return $this->csv($this->buildReportCsv($league, $rows));
    }

    protected function buildReportCsv($league, $claims): string
    {
        $lines = ['claim,claimant,stake_points,deadline,verification_method,status,outcome,evidence_url,resolved_at'];

        foreach ($claims as $claim) {
            $resolution = $claim->latestResolution();

            $lines[] = implode(',', [
                '"'.str_replace('"', '', $claim->claim_text).'"',
                '"'.str_replace('"', '', $claim->claimant?->display_name ?? $claim->claimant_workos_id).'"',
                $claim->stake_points,
                $claim->deadline?->toDateString() ?? '',
                '"'.str_replace('"', '', (string) $claim->verification_method).'"',
                $claim->status,
                $resolution?->outcome ?? '',
                $resolution?->evidence_url ?? '',
                $resolution?->resolved_at?->toAtomString() ?? '',
            ]);
        }

        return implode("\n", $lines)."\n";
    }

    protected function csv(string $body): Response
    {
        return response($body, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="resolution-report.csv"',
        ]);
    }

    protected function assertReader(Request $request, League $league): void
    {
        if (! $league->isMember($request->user()->workos_id) && ! $league->isOwner($request->user()->workos_id)) {
            abort(403, 'Only members of this league can open its settings.');
        }
    }

    protected function assertOwner(Request $request, League $league): void
    {
        if ($league->isCancelled()) {
            abort(403, 'This league is cancelled and read-only. Renew the subscription to edit it.');
        }

        $this->assertReader($request, $league);

        if (! $league->isOwner($request->user()->workos_id)) {
            abort(403, 'Only the league owner can change league settings.');
        }
    }
}
