<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Patch;
use App\Models\Workspace;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $workspace = Workspace::resolve($user, $request->query('workspace'));
        $limits = $user->limits();

        return view('settings', [
            'workspace' => $workspace,
            'workspaces' => $user->workspaces()->orderBy('id')->get(),
            'plan' => $user->plan(),
            'limits' => $limits,
            'usage' => [
                'issues' => $workspace->issues()->count(),
                'metrics' => $workspace->metrics()->count(),
                'history' => $workspace->historyCount(),
            ],
        ]);
    }

    public function createWorkspace(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:120',
        ]);

        if ($user->workspaces()->count() >= $user->limits()['workspaces']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan supports '.$user->limits()['workspaces'].' workspace. Upgrade to Day-2 Starter for more apps.');
        }

        $workspace = Workspace::create([
            'user_id' => $user->id,
            'name' => $data['name'],
            'app_name' => $data['name'],
            'status' => 'unknown',
        ]);

        return redirect()->route('dashboard.index', ['workspace' => $workspace->id])
            ->with('status', 'Created workspace '.$workspace->name.'.');
    }

    public function renameWorkspace(Request $request, Workspace $workspace)
    {
        abort_unless($workspace->user_id === $request->user()->id, 404, 'Workspace not found.');

        $data = $request->validate([
            'name' => 'required|string|max:120',
        ]);

        $workspace->name = $data['name'];
        $workspace->app_name = $data['name'];
        $workspace->save();

        return redirect()->route('settings.index', ['workspace' => $workspace->id])
            ->with('status', 'Renamed workspace to '.$workspace->name.'.');
    }

    public function deleteWorkspace(Request $request, Workspace $workspace)
    {
        abort_unless($workspace->user_id === $request->user()->id, 404, 'Workspace not found.');

        if ($request->user()->workspaces()->count() === 1) {
            return redirect()->route('settings.index')
                ->with('error', 'You need at least one workspace.');
        }

        $workspace->delete();

        return redirect()->route('dashboard.index')
            ->with('status', 'Deleted workspace '.$workspace->name.'.');
    }

    /**
     * issues.csv: the prioritized fix list, highest score first (paid plans).
     * Optional filters: owner, from, to (issue capture date).
     */
    public function exportIssues(Request $request)
    {
        if (! $request->user()->limits()['export']) {
            return redirect()->route('billing.index')
                ->with('error', 'CSV export is part of the Day-2 Starter plan. Upgrade on the billing page.');
        }

        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        $issues = $workspace->issues()
            ->when($request->query('owner'), fn ($query, $owner) => $query->where('owner_name', $owner))
            ->when($request->query('from'), fn ($query, $from) => $query->where('created_at', '>=', $from))
            ->when($request->query('to'), fn ($query, $to) => $query->where('created_at', '<=', $to))
            ->orderBy('score', 'desc')
            ->get();

        $rows = [['id', 'title', 'type', 'severity', 'impact', 'effort', 'score', 'status', 'owner', 'notes']];

        foreach ($issues as $issue) {
            $rows[] = [
                $issue->id,
                $issue->title,
                $issue->type,
                $issue->severity,
                $issue->impact,
                $issue->effort,
                $issue->score,
                $issue->status,
                $issue->owner_name ?? 'Unassigned',
                $issue->notes,
            ];
        }

        return $this->csvResponse($rows, $workspace->app_name.'-issues.csv');
    }

    /**
     * fix-list.csv: the patch log, newest first (paid plans).
     */
    public function exportFixList(Request $request)
    {
        if (! $request->user()->limits()['export']) {
            return redirect()->route('billing.index')
                ->with('error', 'CSV export is part of the Day-2 Starter plan. Upgrade on the billing page.');
        }

        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        $rows = [['shipped_at', 'issue', 'patch_note']];

        foreach ($workspace->patches()->get() as $patch) {
            $rows[] = [
                $patch->shipped_at->toDateString(),
                $patch->issue ? $patch->issue->title : 'General patch',
                $patch->patch_note,
            ];
        }

        return $this->csvResponse($rows, $workspace->app_name.'-fix-list.csv');
    }

    private function csvResponse(array $rows, string $filename)
    {
        $csv = implode("\n", array_map(
            fn (array $row) => implode(',', array_map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"', $row)),
            $rows
        ))."\n";

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
