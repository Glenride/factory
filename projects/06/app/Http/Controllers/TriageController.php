<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\KeywordRule;
use App\Models\Patch;
use App\Models\ScoringRule;
use App\Models\Workspace;
use Illuminate\Http\Request;

class TriageController extends Controller
{
    /**
     * The ranked fix list: highest score first, filterable by type and status.
     */
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        $issues = $workspace->issues()
            ->when($request->query('type'), fn ($query, $type) => $query->where('type', $type))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->get();

        return view('triage', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'issues' => $issues,
            'types' => KeywordRule::TYPES,
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    /**
     * Assign an owner.
     */
    public function assign(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);

        $data = $request->validate([
            'owner_name' => 'required|string|max:120',
        ]);

        $issue->owner_name = $data['owner_name'];
        $issue->save();

        return redirect()->route('triage.index', ['workspace' => $workspace->id])
            ->with('status', 'Assigned "'.$issue->title.'" to '.$issue->owner_name.'.');
    }

    /**
     * Mark an issue resolved. A patch note is required and lands in the patch
     * log (projects/06/PRD.md: resolving an issue records a patch note).
     */
    public function resolve(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);
        $limits = $request->user()->limits();

        $data = $request->validate([
            'patch_note' => 'required|string|max:2000',
            'shipped_at' => 'nullable|date',
        ]);

        if ($workspace->historyCount() >= $limits['history']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan keeps '.$limits['history'].' history entries. Upgrade to Day-2 Starter for full history.');
        }

        $issue->status = 'resolved';
        $issue->save();

        Patch::create([
            'workspace_id' => $workspace->id,
            'issue_id' => $issue->id,
            'patch_note' => $data['patch_note'],
            'shipped_at' => $data['shipped_at'] ?? now()->toDateString(),
        ]);

        return redirect()->route('triage.index', ['workspace' => $workspace->id])
            ->with('status', 'Resolved "'.$issue->title.'" and recorded a patch note.');
    }

    private function ownedWorkspace(Request $request, Issue $issue): Workspace
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        abort_unless($issue->workspace_id === $workspace->id, 404, 'Issue not found in this workspace.');

        return $workspace;
    }
}
