<?php

namespace App\Http\Controllers;

use App\Models\EmailCapture;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmailCaptureController extends Controller
{
    /**
     * Capture an email for the free plain template and the free
     * before/after mockup. One row per email: a repeat submit keeps the
     * first source and just says the address is already on the list.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'source' => ['nullable', 'string', 'in:landing,plain_check'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $source = $validated['source'] ?? 'landing';

        $capture = EmailCapture::firstOrCreate(
            ['email' => $email],
            ['source' => $source],
        );

        return redirect()
            ->to($source === 'plain_check' ? route('plain-check') : route('home').'#email-capture')
            ->with('status', $capture->wasRecentlyCreated
                ? 'You are on the list. I will send the plain template and your before/after.'
                : 'That email is already on the list.');
    }
}
