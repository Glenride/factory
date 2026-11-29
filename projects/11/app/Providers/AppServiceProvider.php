<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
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
     * Cashier handles POST /stripe/webhook itself. This listener is the app's
     * own per-app handling: it turns Stripe's subscription lifecycle into the
     * payment status the app shows (paid / failed / cancelled) and the league
     * state that follows from it.
     */
    public function boot(): void
    {
        Event::listen(WebhookReceived::class, function (WebhookReceived $event): void {
            $type = $event->payload['type'] ?? '';

            if (! in_array($type, [
                'customer.subscription.created',
                'customer.subscription.updated',
                'customer.subscription.deleted',
            ], true)) {
                return;
            }

            $data = $event->payload['data']['object'] ?? [];
            $stripeSubscriptionId = $data['id'] ?? null;
            $stripeCustomerId = $data['customer'] ?? null;
            $stripeStatus = $data['status'] ?? '';

            if (! $stripeSubscriptionId || ! $stripeCustomerId) {
                return;
            }

            $user = User::where('stripe_id', $stripeCustomerId)->first();

            if (! $user) {
                return;
            }

            $status = match ($stripeStatus) {
                'active', 'trialing' => 'active',
                'canceled', 'incomplete_expired' => 'cancelled',
                default => 'failed',
            };

            $user->update(['role' => $status === 'active' ? 'paid' : 'free']);

            foreach ($user->ownedLeagues()->where('status', '!=', 'public')->get() as $league) {
                foreach ($league->subscriptions()
                    ->where('stripe_subscription_id', $stripeSubscriptionId)
                    ->orWhereNull('stripe_subscription_id')
                    ->get() as $record) {
                    $record->update([
                        'stripe_subscription_id' => $stripeSubscriptionId,
                        'stripe_customer_id' => $stripeCustomerId,
                        'status' => $status,
                    ]);
                }

                $league->update([
                    'status' => $status === 'active' ? 'active' : ($status === 'cancelled' ? 'cancelled' : 'pending'),
                ]);
            }
        });
    }
}
