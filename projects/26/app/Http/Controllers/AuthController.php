<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use WorkOS\UserManagement;
use WorkOS\WorkOS;

class AuthController extends Controller
{
    /**
     * Session key holding the one-time state nonce for the WorkOS round trip.
     */
    protected const STATE_SESSION_KEY = 'workos_state';

    /**
     * WorkOS's token endpoint. The SDK normalises this URL internally; the
     * exchange goes through Laravel's HTTP client so it can be faked in tests
     * and fails with an exception instead of a stack trace.
     */
    protected const TOKEN_URL = 'https://api.workos.com/user_management/authenticate';

    /**
     * Show the sign-in page. The only sign-in path is WorkOS AuthKit.
     */
    public function showLoginForm(): View
    {
        return view('auth.login', [
            'configured' => $this->configured(),
        ]);
    }

    /**
     * Start the WorkOS AuthKit sign-in flow.
     *
     * workos-php 4.x has no `new WorkOS($apiKey)` constructor and no
     * `->userManagement` property: WorkOS is a static config holder and
     * UserManagement is instantiated directly. (Verified against the
     * installed workos-php 4.32.0 in vendor/.)
     */
    public function login(): RedirectResponse
    {
        if (! $this->configured()) {
            return redirect()->route('login')->with('error',
                'Sign-in is not configured yet. Set WORKOS_CLIENT_ID and WORKOS_API_KEY in .env (WorkOS Dashboard → Applications → Albert Pass).');
        }

        // One-time nonce: the callback only accepts a state that matches the
        // session that started this sign-in.
        $nonce = bin2hex(random_bytes(32));
        session([self::STATE_SESSION_KEY => $nonce]);

        WorkOS::setApiKey(config('workos.api_key'));
        WorkOS::setClientId(config('workos.client_id'));

        $userManagement = new UserManagement();

        $url = $userManagement->getAuthorizationUrl(
            config('workos.redirect_uri'),
            ['nonce' => $nonce],
            'authkit',
        );

        return redirect($url);
    }

    /**
     * WorkOS redirects back here after sign-in. Validate the state, exchange
     * the code for a user, create or update the local user record, and start
     * a Laravel session. The session is Laravel's own encrypted session
     * cookie; the kit stores no WorkOS access/refresh tokens.
     *
     * Every failure path renders a plain error page with a 400: denied at
     * WorkOS, a forged or expired state, a missing code, or a failed token
     * exchange. No stack trace ever reaches the browser.
     */
    public function callback(Request $request): Response|RedirectResponse
    {
        if (! $this->configured()) {
            return $this->signInFailed('Sign-in is not configured yet.');
        }

        if ($request->filled('error')) {
            return $this->signInFailed('Sign-in was cancelled at Albert Pass. Nothing was changed.');
        }

        $code = $request->query('code');

        if (! is_string($code) || $code === '') {
            return $this->signInFailed('Sign-in did not finish. Start again from the sign-in page.');
        }

        $expected = (string) $request->session()->pull(self::STATE_SESSION_KEY, '');

        if ($expected === '' || ! $this->stateMatches($request->query('state'), $expected)) {
            return $this->signInFailed('That sign-in link is no longer valid. Start again from the sign-in page.');
        }

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout(15)
                ->post(self::TOKEN_URL, [
                    'client_id' => config('workos.client_id'),
                    'client_secret' => config('workos.api_key'),
                    'code' => $code,
                    'grant_type' => 'authorization_code',
                ]);

            $response->throw();

            $workosUser = $response->json('user');
        } catch (\Throwable $e) {
            report($e);

            return $this->signInFailed('Sign-in could not be completed. Try again from the sign-in page.');
        }

        if (! is_array($workosUser) || empty($workosUser['id']) || empty($workosUser['email'])) {
            return $this->signInFailed('Sign-in could not be completed. Try again from the sign-in page.');
        }

        $name = trim(($workosUser['first_name'] ?? '').' '.($workosUser['last_name'] ?? ''));

        $user = User::updateOrCreate(
            ['workos_id' => $workosUser['id']],
            [
                'name' => $name !== '' ? $name : $workosUser['email'],
                'email' => $workosUser['email'],
            ],
        );

        Auth::login($user, remember: true);

        return redirect()->intended(route('dashboard'));
    }

    /**
     * WorkOS is configured only when both values are present. With them
     * absent the app says so instead of sending users to a broken URL.
     */
    protected function configured(): bool
    {
        return filled(config('workos.client_id')) && filled(config('workos.api_key'));
    }

    /**
     * The state comes back as the JSON-encoded array workos-php put in the
     * authorize URL; compare its nonce in constant time.
     */
    protected function stateMatches(mixed $state, string $expected): bool
    {
        if (! is_string($state) || $state === '') {
            return false;
        }

        $decoded = json_decode($state, true);
        $nonce = is_array($decoded) ? ($decoded['nonce'] ?? '') : $state;

        return is_string($nonce) && $nonce !== '' && hash_equals($expected, $nonce);
    }

    /**
     * Render the plain sign-in failure page. The page itself is public, so
     * it carries no account or page data.
     */
    protected function signInFailed(string $message): Response
    {
        return response()->view('auth.error', ['message' => $message], 400);
    }

    /**
     * Sign out locally. The kit stores no WorkOS session, so there is
     * no WorkOS session to revoke here. Apps that keep WorkOS tokens
     * can add a WorkOS-side logout via UserManagement::getLogoutUrl().
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
