<?php

namespace App\Services;

use Stripe\StripeClient;

class StripePayments
{
    private ?StripeClient $client = null;

    /*
     * The Stripe client is built lazily: an app whose STRIPE_SECRET is still
     * a placeholder never constructs a client and never touches the network.
     */
    public function isConfigured(): bool
    {
        $secret = (string) config('services.stripe.secret');

        return $secret !== '' && ! str_contains($secret, 'replace-with-');
    }

    private function client(): StripeClient
    {
        return $this->client ??= new StripeClient((string) config('services.stripe.secret'));
    }

    /*
     * One-time Stripe Checkout for a plan. Returns the Checkout URL Stripe
     * hands back, or null when Stripe is not configured yet.
     */
    public function checkoutUrl(string $priceId, ?string $stripeCustomerId = null): ?string
    {
        if (! $this->isConfigured() || $priceId === '') {
            return null;
        }

        $session = $this->client()->checkout->sessions->create([
            'mode' => 'payment',
            'line_items' => [[
                'price' => $priceId,
                'quantity' => 1,
            ]],
            'customer' => $stripeCustomerId,
            'success_url' => route('checkout.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel'),
        ]);

        return (string) $session->url;
    }

    /*
     * Confirm a Checkout session after Stripe redirects the user back.
     * Returns the payment status plus the charge receipt used for the
     * invoice and refund link on the billing page.
     */
    public function confirm(string $sessionId): array
    {
        if (! $this->isConfigured()) {
            return ['paid' => false, 'payment_intent' => null, 'receipt_url' => null];
        }

        $session = $this->client()->checkout->sessions->retrieve($sessionId);

        $paid = $session->payment_status === 'paid'
            || $session->payment_status === 'no_payment_required';

        $paymentIntent = null;
        $receiptUrl = null;

        if ($paid && is_string($session->payment_intent)) {
            $intent = $this->client()->paymentIntents->retrieve($session->payment_intent);
            $paymentIntent = $intent->id;

            $charge = $intent->latest_charge;

            if (is_string($charge)) {
                $charge = $this->client()->charges->retrieve($charge);
            }

            $receiptUrl = $charge ? (string) $charge->receipt_url : null;
        }

        return [
            'paid' => $paid,
            'payment_intent' => $paymentIntent,
            'receipt_url' => $receiptUrl,
        ];
    }
}
