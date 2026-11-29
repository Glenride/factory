<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Account settings. Email is managed by WorkOS and shown read-only.
     */
    public function show(Request $request): View
    {
        return view('settings', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the ledger display name. Email and identity live in WorkOS.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update(['display_name' => $validated['display_name']]);

        return redirect()->route('settings')
            ->with('status', 'Account updated.');
    }
}
