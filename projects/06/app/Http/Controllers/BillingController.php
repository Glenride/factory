<?php

namespace App\Http\Controllers;

use App\Models\Entitlement;
use Illuminate\Http\Request;
use Stripe\StripeClient;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('billing', [
            'plan' => $user->plan(),
            'plans' => config('day2.plans'),
            'entitlements' => Entitlement::where('user_id', $user->id)
                ->orderBy('purchased_at', 'desc')
                ->get(),
            'stripeConfigured' => (bool) config('services.stripe.secret'),
        ]);
    }

    /**
     * One-time Stripe Checkout for the Day-2 Starter and Ops Review plans.
     * No subscription: mode=payment with a single line item.
     */
    public function subscribe(Request $request)
    {
        $user = $request->user();
        $plan = $request->validate(['plan' => 'required|in:starter,ops_review'])['plan'];
        $planConfig = config('day2.plans')[$plan];
        $price = config('services.stripe.'.$planConfig['stripe_price_key']);

        if (! config('services.stripe.secret')) {
            return redirect()->route('billing.index')
                ->with('error', 'Stripe is not configured. Set STRIPE_SECRET in .env to take payments.');
        }

        if (! $price) {
            return redirect()->route('billing.index')
                ->with('error', 'No Stripe Price ID for the '.$planConfig['label'].' plan. Set STRIPE_PRICE_'.strtoupper($planConfig['stripe_price_key']).' in .env.');
        }

        try {
            $stripe = new StripeClient(config('services.stripe.secret'));

            $session = $stripe->checkout->sessions->create([
                'mode' => 'payment',
                'line_items' => [
                    ['price' => $price, 'quantity' => 1],
                ],
                'metadata' => [
                    'plan' => $plan,
                    'app' => config('theme.name'),
                    'user_id' => (string) $user->id,
                ],
                'success_url' => config('app.url').'/checkout/success?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => config('app.url').'/billing',
            ]);

            return redirect($session->url);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return redirect()->route('billing.index')
                ->with('error', 'Stripe could not create the checkout session: '.$e->getMessage());
        }
    }

    /**
     * Refund a one-time plan purchase. Stripe issues the refund and the
     * entitlement is marked refunded here too, so access reverts to Free
     * straight away; a refund.created webhook makes the same call again and
     * Entitlement::markRefunded is a no-op the second time.
     */
    public function refund(Request $request)
    {
        $user = $request->user();

        $entitlement = Entitlement::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereNotNull('stripe_payment_intent_id')
            ->orderBy('purchased_at', 'desc')
            ->first();

        if (! $entitlement) {
            return redirect()->route('billing.index')
                ->with('error', 'There is no active paid plan to refund.');
        }

        if (! config('services.stripe.secret')) {
            return redirect()->route('billing.index')
                ->with('error', 'Stripe is not configured, so the refund could not be issued. Set STRIPE_SECRET in .env.');
        }

        try {
            $refund = (new StripeClient(config('services.stripe.secret')))->refunds->create([
                'payment_intent' => $entitlement->stripe_payment_intent_id,
            ]);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return redirect()->route('billing.index')
                ->with('error', 'Stripe could not issue the refund: '.$e->getMessage());
        }

        Entitlement::markRefunded($entitlement->stripe_payment_intent_id);

        return redirect()->route('billing.index')
            ->with('status', 'Refunded '.number_format($refund->amount / 100, 2).'. You are back on the free plan.');
    }

    public function checkoutSuccess(Request $request)
    {
        $user = $request->user();
        $sessionId = (string) $request->query('session_id', '');
        $recorded = false;
        $error = null;

        // Stripe is the source of truth: the plan is granted only once the
        // session reports payment_status = paid.
        if ($sessionId && config('services.stripe.secret')) {
            try {
                $session = (new StripeClient(config('services.stripe.secret')))->checkout->sessions->retrieve($sessionId);

                if ($session->payment_status === 'paid') {
                    Entitlement::recordPayment(
                        $user,
                        $session->metadata['plan'] ?? 'starter',
                        $session->id,
                        $session->payment_intent
                    );
                    $recorded = true;
                } else {
                    $error = 'Stripe reports this payment as '.$session->payment_status.'; the plan is not granted yet.';
                }
            } catch (\Stripe\Exception\ApiErrorException $e) {
                $error = 'Could not confirm the payment with Stripe: '.$e->getMessage();
            }
        }

        return view('checkout.success', [
            'plan' => $user->plan(),
            'recorded' => $recorded,
            'error' => $error,
        ]);
    }

    public function checkoutCancel(Request $request)
    {
        return redirect()->route('billing.index')
            ->with('error', 'Checkout cancelled. Nothing was charged.');
    }
}
