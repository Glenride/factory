<?php

namespace Tests\Support;

use App\Services\StripePayments;

/**
 * Stands in for the real Stripe client so the checkout, confirmation and
 * receipt paths can be exercised end to end without a Stripe account.
 */
class FakeStripePayments extends StripePayments
{
    public function __construct(
        private bool $configured = true,
        private array $overrides = []
    ) {
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    public function checkoutUrl(string $priceId, ?string $stripeCustomerId = null): ?string
    {
        if (! $this->configured || $priceId === '') {
            return null;
        }

        return $this->overrides['checkout_url']
            ?? 'https://checkout.stripe.com/c/pay/mock';
    }

    public function confirm(string $sessionId): array
    {
        return array_merge([
            'paid' => true,
            'payment_intent' => 'pi_mock_001',
            'receipt_url' => 'https://stripe.com/receipts/pi_mock_001',
        ], $this->overrides['confirm'] ?? []);
    }
}
