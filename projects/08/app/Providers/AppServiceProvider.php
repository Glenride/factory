<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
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
     * Cashier's Stripe webhook is handled by Cashier itself at
     * POST /stripe/webhook. This app's own rule is the refund rule from the
     * PRD: a recorded Stripe refund moves the account back to Free and locks
     * the paid features.
     */
    public function boot(): void
    {
        /*
         * Every page reports the state of the shared database. If the shared
         * database is unreachable, the app still renders its own code and
         * tells the user the connection is unavailable — it never dies.
         */
        View::composer('layouts.app', function ($view): void {
            try {
                DB::connection()->getPdo();
                $view->with('dbAvailable', true);
            } catch (\Throwable $e) {
                $view->with('dbAvailable', false);
                $view->with('dbError', $e->getMessage());
            }
        });

        Event::listen(WebhookReceived::class, function (WebhookReceived $event): void {
            $payload = $event->payload;

            if (($payload['type'] ?? '') !== 'refund') {
                return;
            }

            $paymentIntent = $payload['data']['object']['payment_intent'] ?? null;

            if (! is_string($paymentIntent)) {
                return;
            }

            User::query()
                ->where('stripe_payment_id', $paymentIntent)
                ->update(['plan' => 'free']);
        });
    }
}
