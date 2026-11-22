<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\ReviewSlot;
use App\Models\User;
use App\Services\StripePayments;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Cashier\Events\WebhookReceived;
use Tests\Support\FakeStripePayments;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_billing_page_shows_the_plans_and_the_current_plan(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/billing');

        $response->assertOk();
        $response->assertSee('Current plan');
        $response->assertSee('Free');
        $response->assertSee('$49');
        $response->assertSee('$126');
        $response->assertSee('Sprint worksheet + PDF export');
        $response->assertSee('Review slot booking');
    }

    public function test_checkout_reports_that_stripe_is_not_configured_yet(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/billing/checkout', [
            'plan' => 'sprint',
        ]);

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error', 'Stripe is not configured for this app yet. Set STRIPE_SECRET and the plan price ids in .env, then retry checkout.');
        $this->assertSame('free', $user->fresh()->plan);
    }

    public function test_checkout_sends_a_signed_in_user_to_stripe(): void
    {
        $user = User::factory()->create();

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $response = $this->actingAs($user)->post('/billing/checkout', [
            'plan' => 'sprint',
        ]);

        $response->assertRedirect('https://checkout.stripe.com/c/pay/mock');
    }

    public function test_a_confirmed_stripe_payment_unlocks_the_paid_features(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $response = $this->actingAs($user)->get('/checkout/success?session_id=cs_mock_001');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('status', 'Payment confirmed. Your sprint features are unlocked.');

        $fresh = $user->fresh();
        $this->assertSame('sprint', $fresh->plan);
        $this->assertTrue($fresh->hasPaidAccess());
        $this->assertSame('pi_mock_001', $fresh->stripe_payment_id);

        $this->actingAs($fresh)->get('/sprint')->assertOk();
    }

    public function test_a_payment_stripe_reports_as_unpaid_does_not_unlock_anything(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments(overrides: [
            'confirm' => ['paid' => false, 'payment_intent' => null, 'receipt_url' => null],
        ]));

        $response = $this->actingAs($user)->get('/checkout/success?session_id=cs_mock_002');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error');

        $fresh = $user->fresh();
        $this->assertSame('free', $fresh->plan);
        $this->assertFalse($fresh->hasPaidAccess());
    }

    public function test_a_cancelled_checkout_leaves_the_plan_free(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/checkout/cancel');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error', 'Checkout cancelled. No charge was made, and paid features stay locked.');
        $this->assertSame('free', $user->fresh()->plan);
    }

    public function test_a_missing_session_id_cannot_confirm_a_payment(): void
    {
        $user = User::factory()->create(['plan' => 'free']);

        $response = $this->actingAs($user)->get('/checkout/success');

        $response->assertRedirect('/billing');
        $response->assertSessionHas('error', 'Stripe did not return a session id, so this payment could not be confirmed. Try the checkout again.');
        $this->assertSame('free', $user->fresh()->plan);
    }

    public function test_a_stripe_refund_webhook_moves_the_account_back_to_free(): void
    {
        $user = User::factory()->create([
            'plan' => 'sprint',
            'stripe_payment_id' => 'pi_refunded_001',
        ]);

        event(new WebhookReceived([
            'type' => 'refund',
            'data' => ['object' => ['payment_intent' => 'pi_refunded_001']],
        ]));

        $this->assertSame('free', $user->fresh()->plan);
        $this->assertFalse($user->fresh()->hasPaidAccess());
    }

    public function test_a_pending_review_is_confirmed_by_the_payment(): void
    {
        $user = User::factory()->create(['plan' => 'review']);

        $review = Review::create([
            'user_id' => $user->id,
            'slot_id' => ReviewSlot::query()->orderBy('id')->first()->id,
            'status' => 'pending',
        ]);

        $this->app->bind(StripePayments::class, fn () => new FakeStripePayments());

        $this->actingAs($user)->get('/checkout/success?session_id=cs_mock_001');

        $this->assertSame('confirmed', $review->fresh()->status);
        $this->assertSame('pi_mock_001', $review->fresh()->stripe_payment_id);
    }
}
