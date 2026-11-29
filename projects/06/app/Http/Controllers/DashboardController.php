<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Workspace;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $workspace = Workspace::resolve($user, $request->query('workspace'));

        return view('dashboard', [
            'user' => $user,
            'workspace' => $workspace,
            'workspaces' => $user->workspaces()->orderBy('id')->get(),
            'plan' => $user->plan(),
            'limits' => $user->limits(),
            'openIssues' => $workspace->issues()->where('status', 'open')->take(5)->get(),
            'recentMetrics' => $workspace->metrics()->take(5)->get(),
            'latestStatus' => $workspace->statusEvents()->first(),
            'issueCount' => $workspace->issues()->count(),
            'metricCount' => $workspace->metrics()->count(),
            'patchCount' => $workspace->patches()->count(),
        ]);
    }
}
