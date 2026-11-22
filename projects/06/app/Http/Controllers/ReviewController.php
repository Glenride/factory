<?php

namespace App\Http\Controllers;

use App\Models\ReviewRequest;
use App\Models\Workspace;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        return view('review', [
            'workspace' => $workspace,
            'workspaces' => $request->user()->workspaces()->orderBy('id')->get(),
            'requests' => $workspace->reviewRequests()->get(),
            'plan' => $request->user()->plan(),
            'limits' => $request->user()->limits(),
        ]);
    }

    /**
     * Ops Review requests are available on the Ops Review plan only.
     */
    public function store(Request $request)
    {
        $workspace = Workspace::resolve($request->user(), $request->query('workspace'));

        if (! $request->user()->limits()['review']) {
            return redirect()->route('billing.index')
                ->with('error', 'The Ops Review plan is required to request a review. Buy it on the billing page.');
        }

        ReviewRequest::create([
            'workspace_id' => $workspace->id,
            'user_id' => $request->user()->id,
            'status' => 'requested',
        ]);

        return redirect()->route('review.index', ['workspace' => $workspace->id])
            ->with('status', 'Ops Review requested for '.$workspace->name.'. We reply within 2 business days.');
    }
}
