<?php

namespace Tests\Support;

use App\Models\User;
use App\Services\StripeBilling;

/**
 * Test double for the Stripe adapter: exercises the subscription flow without
 * any network call. The app never uses this class.
 */
class FakeStripeBilling extends StripeBilling
{
    public function isConfigured(): bool
    {
        return true;
    }

    public function priceId(string $plan): ?string
    {
        return 'price_mock_'.$plan;
    }

    public function startSubscription(User $user, string $plan): array
    {
        // Cashier would create the Stripe customer here; the double records the
        // id locally so the webhook listener can find the user.
        $user->stripe_id = 'cus_mock_'.$plan;
        $user->save();

        return [
            'redirect' => redirect('/billing'),
            'stripe_subscription_id' => 'sub_mock_'.$plan,
            'stripe_customer_id' => 'cus_mock_'.$plan,
        ];
    }

    public function cancel(User $user): void
    {
        // Deliberately does nothing: the real adapter needs live Stripe keys.
    }
}
