<?php

namespace App\Http\Controllers;

use App\Models\League;
use App\Services\Leaderboard;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Leaderboard: server-side standings computed from skin_points, skin_claims,
 * skin_resolutions and skin_leagues. No JavaScript.
 */
class LeaderboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $leagues = League::visibleTo($user);
        $filters = [
            'league' => $request->query('league'),
            'status' => $request->query('status'),
        ];

        $selected = null;

        if ($filters['league']) {
            $selected = League::where('slug', $filters['league'])->first();

            if (! $selected || ! $selected->canRead($user?->workos_id)) {
                return redirect()->route('leaderboard')
                    ->with('error', 'That league is private. Sign in as a member to see its leaderboard.');
            }
        }

        $leagueIds = $selected ? [$selected->id] : $leagues->pluck('id')->all();

        return view('leaderboard', [
            'leagues' => $leagues,
            'filters' => $filters,
            'standings' => (new Leaderboard)->standings($leagueIds, $filters['status']),
            'claims' => (new Leaderboard)->claims($leagueIds, $filters['status']),
        ]);
    }

    public function export(Request $request, Leaderboard $leaderboard): Response
    {
        $user = $request->user();
        $leagues = League::visibleTo($user);

        $leagueIds = $request->query('league')
            ? [$leagues->where('slug', $request->query('league'))->first()?->id]
            : $leagues->pluck('id')->all();

        $leagueIds = array_filter($leagueIds);

        return response($leaderboard->toCsv($leaderboard->standings($leagueIds, $request->query('status'))), 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="leaderboard.csv"',
        ]);
    }
}
