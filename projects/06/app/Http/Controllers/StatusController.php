<?php

namespace App\Http\Controllers;

use App\Models\StatusEvent;
use App\Models\Workspace;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        return view('status', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'events' => $workspace->statusEvents()->get(),
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    /**
     * Manual status update: up / degraded / down, last deploy date, errors.
     */
    public function store(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));
        $limits = $request->user()->limits();

        $data = $request->validate([
            'status' => 'required|in:'.implode(',', StatusEvent::STATUSES),
            'last_deploy_date' => 'nullable|date',
            'error_count' => 'nullable|integer|min:0',
        ]);

        if ($workspace->historyCount() >= $limits['history']) {
            return redirect()->route('billing.index')
                ->with('error', 'The free plan keeps '.$limits['history'].' history entries. Upgrade to Day-2 Starter for full history.');
        }

        StatusEvent::create([
            'workspace_id' => $workspace->id,
            'status' => $data['status'],
            'last_deploy_date' => $data['last_deploy_date'],
            'error_count' => $data['error_count'] ?? 0,
        ]);

        $workspace->status = $data['status'];
        $workspace->last_deploy_date = $data['last_deploy_date'] ?? $workspace->last_deploy_date;
        $workspace->error_count = $data['error_count'] ?? $workspace->error_count;
        $workspace->save();

        return redirect()->route('status.index', ['workspace' => $workspace->id])
            ->with('status', 'Status recorded: '.$data['status'].'.');
    }
}
