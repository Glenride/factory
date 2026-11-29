<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\RedirectResponse;

/**
 * Stripe billing through Cashier. Each factory app has its own Stripe products
 * and prices (STRIPE_PRICE_COMMUNITY / STRIPE_PRICE_PILOT in .env); the keys are
 * placeholders until the app is pointed at a real Stripe account, and checkout
 * stays off until then rather than failing.
 */
class StripeBilling
{
    public const PLANS = [
        'community' => 'Community League',
        'pilot' => 'Pilot League',
    ];

    public function isConfigured(): bool
    {
        $key = (string) config('services.stripe.key');
        $secret = (string) config('services.stripe.secret');

        return $key !== ''
            && $secret !== ''
            && ! str_contains($key, 'your_')
            && ! str_contains($secret, 'your_');
    }

    public function priceId(string $plan): ?string
    {
        $priceId = match ($plan) {
            'community' => (string) config('services.stripe.price_community'),
            'pilot' => (string) config('services.stripe.price_pilot'),
            default => '',
        };

        return $priceId !== '' && ! str_contains($priceId, 'your_') ? $priceId : null;
    }

    /**
     * Start the Stripe Checkout subscription. Returns the redirect to Stripe
     * plus whatever Stripe IDs are already known; Cashier fills the subscription
     * id in when its webhook fires.
     *
     * @return array{redirect: RedirectResponse, stripe_subscription_id: ?string, stripe_customer_id: ?string}
     */
    public function startSubscription(User $user, string $plan): array
    {
        $checkout = $user->newSubscription('default', $this->priceId($plan))->checkout([
            'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        return [
            'redirect' => $checkout,
            'stripe_subscription_id' => null,
            'stripe_customer_id' => $user->stripe_id,
        ];
    }

    public function cancel(User $user): void
    {
        $subscription = $user->subscription('default');

        if ($subscription) {
            $subscription->cancel();
        }
    }
}
