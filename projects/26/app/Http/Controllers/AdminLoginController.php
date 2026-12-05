<?php

namespace App\Http\Controllers;

use App\Models\AppSubscription;
use App\Models\BillingPlan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Super-admin magic-link sign-in for the site owner.
 *
 * Active only when PLAINPAGE_ADMIN_TOKEN_HASH (sha256 of the token) and
 * PLAINPAGE_ADMIN_EMAIL are set in .env. The token itself is never stored
 * or committed; the owner opens /admin/login/{token} once and gets a
 * normal session. WorkOS stays the customer sign-in path.
 */
class AdminLoginController extends Controller
{
    public function login(Request $request, string $token): RedirectResponse
    {
        $hash = (string) config('plainpage.admin_token_hash', '');
        $email = (string) config('plainpage.admin_email', '');

        abort_if($hash === '' || $email === '', 404);
        abort_unless(hash_equals($hash, hash('sha256', $token)), 404);

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'D\'Vaughn House']
        );
        $user->forceFill(['is_admin' => true])->save();

        $build = BillingPlan::where('name', 'Build')->first();
        if ($build && ! $user->plan()) {
            AppSubscription::create([
                'user_id' => $user->id,
                'plan_id' => $build->id,
                'status' => 'active',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
