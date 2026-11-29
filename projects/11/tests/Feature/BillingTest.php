<?php

namespace Tests\Feature;

use App\Models\League;
use App\Models\LeagueSubscription;
use App\Models\User;
use App\Services\StripeBilling;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Events\WebhookReceived;
use Tests\Support\FakeStripeBilling;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    protected function withFakeStripe(): void
    {
        $this->app->bind(StripeBilling::class, FakeStripeBilling::class);
    }

    public function test_the_billing_page_lists_the_plans_and_says_when_stripe_is_not_configured(): void
    {
        $user = User::factory()->create(['workos_id' => 'payer_one']);

        $response = $this->actingAs($user)->get('/billing');

        $response->assertOk();
        $response->assertSee('Community League');
        $response->assertSee('Pilot League');
        $response->assertSee('$49/mo');
        $response->assertSee("Billing isn't set up yet", false);
        $this->assertSame(0, LeagueSubscription::count());
    }

    public function test_subscribing_without_stripe_keys_does_not_create_a_league(): void
    {
        $user = User::factory()->create(['workos_id' => 'payer_one']);

        $response = $this->actingAs($user)->post('/billing/subscribe', ['plan' => 'community']);

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error');
        $this->assertSame(1, League::count()); // only the seeded public league
    }

    public function test_subscribing_creates_a_private_league_and_a_pending_subscription_record(): void
    {
        $this->withFakeStripe();
        $user = User::factory()->create(['workos_id' => 'payer_one']);

        $response = $this->actingAs($user)->post('/billing/subscribe', ['plan' => 'community']);

        $response->assertRedirect();

        $league = League::where('owner_workos_id', 'payer_one')->first();
        $this->assertNotNull($league);
        // The league opens in 'pending' until Stripe's webhook confirms payment.
        $this->assertSame('pending', $league->status);

        $subscription = LeagueSubscription::where('league_id', $league->id)->first();
        $this->assertNotNull($subscription);
        $this->assertSame('community', $subscription->plan);
        $this->assertSame('pending', $subscription->status);
        $this->assertSame('sub_mock_community', $subscription->stripe_subscription_id);
    }

    public function test_a_stripe_webhook_sets_the_payment_status_and_grants_access(): void
    {
        $this->withFakeStripe();
        $user = User::factory()->create(['workos_id' => 'payer_one']);

        $this->actingAs($user)->post('/billing/subscribe', ['plan' => 'pilot']);

        $league = League::where('owner_workos_id', 'payer_one')->first();

        event(new WebhookReceived([
            'type' => 'customer.subscription.created',
            'data' => [
                'object' => [
                    'id' => 'sub_mock_pilot',
                    'customer' => 'cus_mock_pilot',
                    'status' => 'active',
                ],
            ],
        ]));

        $subscription = LeagueSubscription::where('league_id', $league->id)->first();

        $this->assertSame('active', $subscription->status);
        $this->assertSame('active', $league->fresh()->status);
        $this->assertSame('paid', $user->fresh()->role);
    }

    public function test_cancelling_makes_the_leagues_read_only(): void
    {
        $this->withFakeStripe();
        $user = User::factory()->create(['workos_id' => 'payer_one']);

        $this->actingAs($user)->post('/billing/subscribe', ['plan' => 'community']);
        $league = League::where('owner_workos_id', 'payer_one')->first();

        $response = $this->actingAs($user)->post('/billing/cancel');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('status');

        $this->assertSame('cancelled', $league->fresh()->status);
        $this->assertSame('cancelled', LeagueSubscription::where('league_id', $league->id)->first()->status);
        $this->assertSame('free', $user->fresh()->role);
    }
}
