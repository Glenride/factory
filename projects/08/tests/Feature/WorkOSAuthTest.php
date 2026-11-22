<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\WorkOSAuth;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakeWorkOSAuth;
use Tests\TestCase;

class WorkOSAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_are_sent_to_the_sign_in_page_from_the_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/billing')->assertRedirect('/login');
        $this->get('/settings')->assertRedirect('/login');
    }

    public function test_the_sign_in_page_offers_workos_only(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Continue with WorkOS');
        $response->assertSee('WorkOS AuthKit');
    }

    public function test_sign_in_builds_the_workos_authorization_url_for_this_app(): void
    {
        // No fake here: this is the real WorkOS SDK building the authorization
        // URL from the configured client id and this app's own redirect URL
        // (getAuthorizationUrl makes no network call).
        config([
            'workos.client_id' => 'client_01SHAREDALBERTPASS',
            'workos.api_key' => 'api_key_for_the_shared_albert_pass_app',
            'workos.redirect_url' => 'https://brief.example.com/authenticate',
        ]);

        $response = $this->get('/auth/start');

        $response->assertRedirect();
        $location = $response->headers->get('Location');

        $this->assertStringStartsWith('https://api.workos.com/user_management/authorize', $location);
        $this->assertStringContainsString('provider=authkit', $location);
        $this->assertStringContainsString(
            urlencode(config('workos.redirect_url')),
            $location
        );
    }

    public function test_the_workos_callback_creates_the_app_user_and_signs_in(): void
    {
        $this->app->bind(WorkOSAuth::class, fn () => new FakeWorkOSAuth());

        $response = $this->get('/authenticate?code=mock-authorization-code');

        $response->assertRedirect('/dashboard');

        $user = User::query()->where('workos_id', 'user_workos_alicia')->first();

        $this->assertNotNull($user);
        $this->assertSame('alicia@example.com', $user->email);
        $this->assertSame('Alicia Owens', $user->name);
        $this->assertSame('free', $user->plan);

        $dashboard = $this->get('/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Alicia Owens');
    }

    public function test_signing_in_twice_does_not_create_two_app_users(): void
    {
        $this->app->bind(WorkOSAuth::class, fn () => new FakeWorkOSAuth());

        $this->get('/authenticate?code=mock-authorization-code');
        $this->get('/authenticate?code=mock-authorization-code');

        $this->assertSame(1, User::query()->where('workos_id', 'user_workos_alicia')->count());
    }

    public function test_a_failed_workos_exchange_returns_to_sign_in_with_an_error(): void
    {
        $this->app->bind(WorkOSAuth::class, fn () => new FakeWorkOSAuth(true, 'WorkOS rejected the authorization code.'));

        $response = $this->get('/authenticate?code=bad-code');

        $response->assertRedirect('/login');
        $response->assertSessionHas('error', 'WorkOS sign-in failed: WorkOS rejected the authorization code.');
        $this->assertSame(0, User::count());
    }

    public function test_an_unconfigured_workos_app_reports_the_missing_env_values(): void
    {
        $this->app->bind(WorkOSAuth::class, fn () => new FakeWorkOSAuth(false));

        $response = $this->get('/auth/start');

        $response->assertRedirect('/login');
        $response->assertSessionHas('error', 'Sign-in is not configured yet. Set WORKOS_CLIENT_ID and WORKOS_API_KEY (the shared Albert Pass values) in .env.');
    }
}
