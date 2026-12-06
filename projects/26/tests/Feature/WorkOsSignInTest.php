<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The WorkOS round trip on an https public domain: /auth/start -> Albert
 * Pass -> /authenticate. Every WorkOS call is faked; nothing leaves the
 * test process.
 */
class WorkOsSignInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'workos.client_id' => 'client_test_albert_pass',
            'workos.api_key' => 'sk_test_workos',
            'workos.redirect_uri' => 'https://plainpage.yourdomain.com/authenticate',
            'workos.redirect_url' => 'https://plainpage.yourdomain.com/authenticate',
        ]);
    }

    public function test_a_valid_callback_creates_the_user_and_lands_on_the_dashboard(): void
    {
        Http::fake([
            'api.workos.com/*' => Http::response([
                'user' => [
                    'id' => 'user_01HTEST',
                    'email' => 'maya@example.com',
                    'first_name' => 'Maya',
                    'last_name' => 'Chen',
                ],
            ], 200),
        ]);

        $start = $this->get('/auth/start');

        $start->assertStatus(302);

        $location = (string) $start->headers->get('Location');

        // The public https callback is used, not a localhost or request-host URL.
        $this->assertStringContainsString('api.workos.com', $location);
        $this->assertStringContainsString(
            'redirect_uri='.rawurlencode('https://plainpage.yourdomain.com/authenticate'),
            $location
        );

        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);
        $this->assertArrayHasKey('state', $query);

        $callback = $this->get('/authenticate?code=code_test_123&state='.rawurlencode($query['state']));

        $callback->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();

        $user = User::where('email', 'maya@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('user_01HTEST', $user->workos_id);
        $this->assertSame('Maya Chen', $user->name);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'user_management/authenticate')
                && $request['code'] === 'code_test_123'
                && $request['client_id'] === 'client_test_albert_pass';
        });
    }

    public function test_a_denied_sign_in_lands_on_the_plain_error_page(): void
    {
        Http::fake();

        $this->get('/authenticate?error=access_denied&error_description=user+denied+the+request')
            ->assertStatus(400)
            ->assertSee('Sign-in was cancelled at Albert Pass.');

        $this->assertGuest();
        Http::assertNothingSent();
    }

    public function test_a_forged_state_lands_on_the_plain_error_page(): void
    {
        $this->get('/auth/start')->assertStatus(302);

        Http::fake();

        $this->get('/authenticate?code=code_test_123&state='.rawurlencode('{"nonce":"not-the-one"}'))
            ->assertStatus(400)
            ->assertSee('That sign-in link is no longer valid.');

        $this->assertGuest();
        Http::assertNothingSent();
    }

    public function test_a_callback_without_a_code_lands_on_the_plain_error_page(): void
    {
        Http::fake();

        $this->get('/authenticate')
            ->assertStatus(400)
            ->assertSee('Sign-in did not finish.');

        $this->assertGuest();
        Http::assertNothingSent();
    }
}
