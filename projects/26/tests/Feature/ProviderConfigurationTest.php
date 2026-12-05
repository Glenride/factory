<?php

namespace Tests\Feature;

use App\Models\BillingPlan;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Item 6: providers read only from .env, fail closed when absent, and
 * never fake a successful purchase or sign-in.
 */
class ProviderConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sign_in_fails_closed_when_workos_is_not_configured(): void
    {
        config(['workos.client_id' => null, 'workos.api_key' => null]);

        $this->get('/auth/start')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->get('/login')
            ->assertOk()
            ->assertSee("Sign-in isn't set up yet.", false);
    }

    public function test_sign_in_redirects_to_workos_when_configured(): void
    {
        config([
            'workos.client_id' => 'client_test_albert_pass',
            'workos.api_key' => 'sk_test_workos',
            'workos.redirect_url' => 'http://localhost/authenticate',
        ]);

        $response = $this->get('/auth/start');

        $response->assertStatus(302);
        $this->assertStringContainsString('api.workos.com', $response->headers->get('Location'));
        $this->assertStringContainsString('client_test_albert_pass', $response->headers->get('Location'));
    }

    public function test_billing_fails_closed_when_stripe_keys_are_absent(): void
    {
        config(['services.stripe.key' => null, 'services.stripe.secret' => null]);

        $user = User::create(['name' => 'Maya', 'email' => 'maya@example.com']);

        $this->actingAs($user)->get('/billing')
            ->assertOk()
            ->assertSee("Billing isn't set up yet.", false)
            ->assertDontSee('Subscribe');
    }

    public function test_the_stripe_webhook_is_csrf_exempt_but_rejects_unsigned_payloads(): void
    {
        $this->post('/stripe/webhook', [])
            ->assertStatus(403);
    }

    public function test_the_build_checkout_price_is_read_from_env_at_checkout_time(): void
    {
        config(['services.stripe.price_build' => 'price_test_from_env']);

        $plan = BillingPlan::where('name', 'Build')->first();

        $this->assertSame('price_test_from_env', $plan->stripePriceId());
        $this->assertSame(29900, $plan->price_cents);
    }
}
