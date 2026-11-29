<?php

namespace App\Http\Controllers;

use App\Models\League;
use App\Models\LeagueSubscription;
use App\Models\Member;
use App\Services\StripeBilling;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request, StripeBilling $billing): View
    {
        $user = $request->user();

        return view('billing', [
            'user' => $user,
            'subscription' => $user->subscription('default'),
            'billingConfigured' => $billing->isConfigured(),
            'plans' => StripeBilling::PLANS,
            'leagueSubscriptions' => LeagueSubscription::whereIn('league_id', $user->ownedLeagues()->pluck('id'))
                ->orderBy('created_at', 'desc')
                ->get(),
        ]);
    }

    /**
     * Subscribe: create (or reuse) the user's private league, record it in
     * skin_subscriptions, and send them to Stripe Checkout.
     */
    public function subscribe(Request $request, StripeBilling $billing): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:community,pilot'],
        ]);

        $plan = $validated['plan'];
        $user = $request->user();

        if (! $billing->isConfigured() || ! $billing->priceId($plan)) {
            return redirect()->route('billing')
                ->with('error', 'Stripe is not configured for this app yet. Set STRIPE_KEY, STRIPE_SECRET, and the plan price ids in .env, then subscribe.');
        }

        $league = $this->leagueForSubscription($user, $plan);
        $checkout = $billing->startSubscription($user, $plan);

        LeagueSubscription::create([
            'league_id' => $league->id,
            'stripe_subscription_id' => $checkout['stripe_subscription_id'],
            'stripe_customer_id' => $checkout['stripe_customer_id'],
            'plan' => $plan,
            'status' => 'pending',
        ]);

        $league->update(['stripe_customer_id' => $checkout['stripe_customer_id']]);

        return $checkout['redirect'];
    }

    /**
     * Cancel: cancel the Stripe subscription and make the league read-only.
     */
    public function cancel(Request $request, StripeBilling $billing): RedirectResponse
    {
        $user = $request->user();
        $billing->cancel($user);

        foreach ($user->ownedLeagues()->where('status', '!=', 'public')->get() as $league) {
            $league->update(['status' => 'cancelled']);

            foreach ($league->subscriptions()->get() as $subscription) {
                $subscription->update(['status' => 'cancelled']);
            }
        }

        $user->update(['role' => 'free']);

        return redirect()->route('billing')
            ->with('status', 'Subscription cancelled. Your league is read-only from now on.');
    }

    public function portal(Request $request): RedirectResponse
    {
        return $request->user()->redirectToBillingPortal(route('billing'));
    }

    public function checkoutSuccess(): RedirectResponse
    {
        return redirect()->route('billing')
            ->with('status', 'Payment complete. Stripe will confirm the subscription.');
    }

    public function checkoutCancel(): RedirectResponse
    {
        return redirect()->route('billing')
            ->with('status', 'Checkout cancelled. No charge was made.');
    }

    /**
     * A paid league: reuse the user's own private league, or create one and
     * make them its owner.
     */
    protected function leagueForSubscription($user, string $plan): League
    {
        $league = $user->ownedLeagues()->where('status', '!=', 'public')->first();

        if (! $league) {
            $name = $user->display_name."'s League";

            $league = League::create([
                'name' => $name,
                'slug' => League::makeSlug($name.'-'.strtolower($plan)),
                'owner_workos_id' => $user->workos_id,
                'status' => 'pending',
            ]);

            Member::create([
                'league_id' => $league->id,
                'workos_id' => $user->workos_id,
                'role' => 'owner',
                'joined_at' => now(),
            ]);
        }

        return $league;
    }
}
