<?php

namespace App\Providers;

use App\Models\Entitlement;
use App\Models\User;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Laravel\Cashier\Events\WebhookReceived;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * Cashier owns POST /stripe/webhook and verifies the Stripe signature when
     * STRIPE_WEBHOOK_SECRET is set. It dispatches WebhookReceived for every
     * payload; that is where Day-2 Ops moves its own entitlement rows, because
     * the plans here are one-time Stripe payments rather than Cashier
     * subscriptions.
     */
    public function boot(): void
    {
        Event::listen(WebhookReceived::class, function (WebhookReceived $event) {
            $payload = $event->payload;
            $object = $payload['data']['object'] ?? [];

            if (($payload['type'] ?? '') === 'checkout.session.completed') {
                $userId = (int) ($object['metadata']['user_id'] ?? 0);
                $plan = $object['metadata']['plan'] ?? null;
                $user = $userId > 0 ? User::find($userId) : null;

                if ($user && $plan) {
                    Entitlement::recordPayment(
                        $user,
                        $plan,
                        $object['id'] ?? null,
                        $object['payment_intent'] ?? null
                    );
                }

                return;
            }

            if (($payload['type'] ?? '') === 'refund.created') {
                Entitlement::markRefunded((string) ($object['payment_intent'] ?? ''));
            }
        });
    }
}
