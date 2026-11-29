<?php

namespace App\Http\Controllers;

use App\Models\Patch;
use App\Models\Workspace;
use Illuminate\Http\Request;

class PatchController extends Controller
{
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        return view('patches', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'patches' => $workspace->patches()->get(),
            'issues' => $workspace->issues()->get(),
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    public function store(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));
        $limits = $request->user()->limits();

        $data = $request->validate([
            'patch_note' => 'required|string|max:2000',
            'shipped_at' => 'required|date',
            'issue_id' => 'nullable|integer',
        ]);

        if ($workspace->historyCount() >= $limits['history']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan keeps '.$limits['history'].' history entries. Upgrade to Day-2 Starter for full history.');
        }

        if ($data['issue_id']) {
            $issue = $workspace->issues()->where('id', $data['issue_id'])->first();

            if (! $issue) {
                return redirect()->route('patches.index', ['workspace' => $workspace->id])
                    ->with('error', 'Issue #'.$data['issue_id'].' is not in this workspace.');
            }
        }

        Patch::create([
            'workspace_id' => $workspace->id,
            'issue_id' => $data['issue_id'],
            'patch_note' => $data['patch_note'],
            'shipped_at' => $data['shipped_at'],
        ]);

        return redirect()->route('patches.index', ['workspace' => $workspace->id])
            ->with('status', 'Patch logged for '.$data['shipped_at'].'.');
    }
}
