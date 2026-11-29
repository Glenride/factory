<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\League;
use App\Models\Point;
use App\Models\Resolution;
use App\Models\Rule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Signed-in home: my claims, the league overview, and recent resolutions.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $league = $user->activeLeague();

        $myClaims = Claim::where('claimant_workos_id', $user->workos_id)
            ->orderBy('created_at', 'desc')
            ->get();

        $leagueClaimIds = $league
            ? Claim::where('league_id', $league->id)->pluck('id')
            : [];

        $recentResolutions = $leagueClaimIds
            ? Resolution::whereIn('claim_id', $leagueClaimIds)
                ->orderBy('resolved_at', 'desc')
                ->take(10)
                ->get()
            : [];

        return view('dashboard', [
            'user' => $user,
            'league' => $league,
            'memberCount' => $league ? $league->members()->count() : 0,
            'nextDeadline' => $league ? $league->nextDeadline() : null,
            'myPoints' => $league
                ? Point::where('workos_id', $user->workos_id)->where('league_id', $league->id)->first()
                : null,
            'myClaims' => $myClaims,
            'recentResolutions' => $recentResolutions,
            'rules' => Rule::ordered(),
            'subscription' => $user->subscription('default'),
        ]);
    }
}
