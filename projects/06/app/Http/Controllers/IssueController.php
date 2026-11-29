<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\KeywordRule;
use App\Models\ScoringRule;
use App\Models\Workspace;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        $issues = $workspace->issues()
            ->when($request->query('type'), fn ($query, $type) => $query->where('type', $type))
            ->when($request->query('severity'), fn ($query, $severity) => $query->where('severity', $severity))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->get();

        return view('issues.index', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'issues' => $issues,
            'types' => KeywordRule::TYPES,
            'severities' => ScoringRule::labels('severity'),
            'impacts' => ScoringRule::labels('impact'),
            'efforts' => ScoringRule::labels('effort'),
            'statuses' => Issue::STATUSES,
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function store(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));
        $limits = $request->user()->limits();

        if ($workspace->issues()->count() >= $limits['issues']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan holds '.$limits['issues'].' issues. Upgrade to Day-2 Starter for unlimited issues.');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string',
            'severity' => 'required|string',
            'impact' => 'required|string',
            'effort' => 'required|string',
            'notes' => 'nullable|string|max:2000',
        ]);

        foreach (['severity' => 'severity', 'impact' => 'impact', 'effort' => 'effort'] as $field => $ruleField) {
            if (! in_array($data[$field], ScoringRule::labels($ruleField), true)) {
                return redirect()->back()
                    ->with('error', 'Unknown '.$field.' '.$data[$field].'. Use: '.implode(', ', ScoringRule::labels($ruleField)).'.');
            }
        }

        $issue = Issue::create([
            'workspace_id' => $workspace->id,
            'title' => $data['title'],
            'type' => $data['type'] ?: null,
            'severity' => $data['severity'],
            'impact' => $data['impact'],
            'effort' => $data['effort'],
            'notes' => $data['notes'],
        ]);

        return redirect()->route('issues.index', ['workspace' => $workspace->id])
            ->with('status', 'Captured '.$issue->title.': classified as '.$issue->type.', score '.$issue->score.'.');
    }

    public function create(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        return view('issues.form', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'issue' => null,
            'types' => KeywordRule::TYPES,
            'severities' => ScoringRule::labels('severity'),
            'impacts' => ScoringRule::labels('impact'),
            'efforts' => ScoringRule::labels('effort'),
            'statuses' => Issue::STATUSES,
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function show(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);

        return view('issues.show', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'issue' => $issue,
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function edit(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);

        return view('issues.form', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'issue' => $issue,
            'types' => KeywordRule::TYPES,
            'severities' => ScoringRule::labels('severity'),
            'impacts' => ScoringRule::labels('impact'),
            'efforts' => ScoringRule::labels('effort'),
            'statuses' => Issue::STATUSES,
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function update(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string',
            'severity' => 'required|string',
            'impact' => 'required|string',
            'effort' => 'required|string',
            'status' => 'required|in:'.implode(',', Issue::STATUSES),
            'owner_name' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:2000',
        ]);

        foreach (['severity' => 'severity', 'impact' => 'impact', 'effort' => 'effort'] as $field => $ruleField) {
            if (! in_array($data[$field], ScoringRule::labels($ruleField), true)) {
                return redirect()->back()
                    ->with('error', 'Unknown '.$field.' '.$data[$field].'. Use: '.implode(', ', ScoringRule::labels($ruleField)).'.');
            }
        }

        $issue->fill([
            'title' => $data['title'],
            'type' => $data['type'] ?: $issue->type,
            'severity' => $data['severity'],
            'impact' => $data['impact'],
            'effort' => $data['effort'],
            'status' => $data['status'],
            'owner_name' => $data['owner_name'],
            'notes' => $data['notes'],
        ]);
        $issue->save();

        return redirect()->route('issues.show', ['issue' => $issue->id, 'workspace' => $workspace->id])
            ->with('status', 'Updated '.$issue->title.': score recomputed to '.$issue->score.'.');
    }

    public function destroy(Request $request, Issue $issue)
    {
        $workspace = $this->ownedWorkspace($request, $issue);
        $issue->delete();

        return redirect()->route('issues.index', ['workspace' => $workspace->id])
            ->with('status', 'Deleted issue #'.$issue->id.'.');
    }

    private function ownedWorkspace(Request $request, Issue $issue): Workspace
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        abort_unless($issue->workspace_id === $workspace->id, 404, 'Issue not found in this workspace.');

        return $workspace;
    }
}
