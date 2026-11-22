<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\Review;
use App\Models\User;
use App\Services\StripePayments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController
{
    public function __construct(private StripePayments $payments)
    {
    }

    /*
     * Billing page: current plan, the two one-time plans, the Stripe receipt
     * of the last payment, and the refund link that goes with it.
     */
    public function index(Request $request): View
    {
        return $this->billingView($request->user());
    }

    /*
     * One-time Stripe Checkout for the Sprint or Review plan.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:sprint,review'],
        ]);

        if (! $this->payments->isConfigured()) {
            return redirect()->route('billing')->with(
                'error',
                'Stripe is not configured for this app yet. Set STRIPE_SECRET and the plan price ids in .env, then retry checkout.'
            );
        }

        $priceId = (string) config(
            $validated['plan'] === 'review'
                ? 'services.stripe.price_review'
                : 'services.stripe.price_sprint'
        );

        $url = $this->payments->checkoutUrl($priceId, $request->user()->stripe_id);

        if ($url === null) {
            return redirect()->route('billing')->with(
                'error',
                'Stripe could not create a checkout session for the '.$validated['plan'].' plan. Check its price id in .env and try again.'
            );
        }

        $request->session()->put('checkout_plan', $validated['plan']);

        return redirect($url);
    }

    /*
     * Stripe redirects the user back here. The payment is confirmed against
     * the live Checkout session, the plan is recorded, and pending review
     * bookings for this user are confirmed.
     */
    public function success(Request $request): RedirectResponse
    {
        $user = $request->user();
        $sessionId = trim((string) $request->query('session_id', ''));

        if ($sessionId === '') {
            return redirect()->route('billing')
                ->with('error', 'Stripe did not return a session id, so this payment could not be confirmed. Try the checkout again.');
        }

        try {
            $result = $this->payments->confirm($sessionId);
        } catch (\Throwable $e) {
            return redirect()->route('billing')
                ->with('error', 'Stripe could not confirm this payment: '.$e->getMessage());
        }

        if (! $result['paid']) {
            return redirect()->route('billing')
                ->with('error', 'Stripe reports this payment is not paid yet. Your paid features stay locked; run the checkout again to retry.');
        }

        $plan = $request->session()->get('checkout_plan', 'sprint');

        $user->update([
            'plan' => $plan === 'review' ? 'review' : 'sprint',
            'stripe_payment_id' => $result['payment_intent'],
            'stripe_receipt_url' => $result['receipt_url'],
        ]);

        Review::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'confirmed',
                'stripe_payment_id' => $result['payment_intent'],
            ]);

        return redirect()->route('billing')
            ->with('status', 'Payment confirmed. Your '.$plan.' features are unlocked.');
    }

    /*
     * The user backed out of Stripe Checkout: nothing was charged.
     */
    public function cancel(Request $request): RedirectResponse
    {
        return redirect()->route('billing')
            ->with('error', 'Checkout cancelled. No charge was made, and paid features stay locked.');
    }

    private function billingView(User $user): View
    {
        return view('billing', [
            'user' => $user,
            'plans' => Plan::query()->orderBy('price_cents')->get(),
            'configured' => $this->payments->isConfigured(),
        ]);
    }
}
