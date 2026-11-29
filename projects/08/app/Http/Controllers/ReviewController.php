<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewSlot;
use App\Models\Sprint;
use App\Services\StripePayments;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController
{
    public function __construct(private StripePayments $payments)
    {
    }

    /*
     * GET /reviews - the open pilot review slots, the sprints that can be
     * reviewed, and this account's review bookings.
     */
    public function index(Request $request): View
    {
        $slots = ReviewSlot::query()->orderBy('slot_at')->get();

        return view('reviews.index', [
            'slots' => $slots,
            'available' => array_filter(
                $slots->all(),
                static fn (ReviewSlot $slot): bool => $slot->isAvailable()
            ),
            'reviews' => Review::query()
                ->where('user_id', $request->user()->id)
                ->orderBy('id', 'desc')
                ->get(),
            'sprints' => Sprint::query()
                ->where('user_id', $request->user()->id)
                ->where('status', 'submitted')
                ->orderBy('id', 'desc')
                ->get(),
        ]);
    }

    /*
     * POST /reviews/book - hold a slot and send the user to Stripe Checkout
     * for the Review plan. The booking stays pending until the payment is
     * confirmed at /checkout/success.
     */
    public function book(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slot_id' => ['required', 'integer'],
            'sprint_id' => ['required', 'integer'],
        ]);

        $user = $request->user();

        $sprint = Sprint::query()->where('user_id', $user->id)->find((int) $validated['sprint_id']);

        if (! $sprint) {
            return redirect()->route('reviews.index')
                ->with('error', 'That sprint is not on your account.');
        }

        $slot = ReviewSlot::find((int) $validated['slot_id']);

        if (! $slot || ! $slot->isAvailable()) {
            $next = ReviewSlot::available();
            $nextLabel = $next
                ? $next[0]->slot_at->format('D, M j, Y')
                : 'no open slots left this pilot';

            return redirect()->route('reviews.index')
                ->with('error', 'That slot is full. Next available: '.$nextLabel.'.');
        }

        if (! $this->payments->isConfigured()) {
            return redirect()->route('reviews.index')
                ->with('error', 'Stripe is not configured for this app yet. Set STRIPE_SECRET and STRIPE_PRICE_REVIEW in .env to book a review.');
        }

        $review = Review::create([
            'user_id' => $user->id,
            'sprint_id' => $sprint->id,
            'slot_id' => $slot->id,
            'status' => 'pending',
        ]);

        $url = $this->payments->checkoutUrl(
            (string) config('services.stripe.price_review'),
            $user->stripe_id
        );

        if ($url === null) {
            $review->delete();

            return redirect()->route('reviews.index')
                ->with('error', 'Stripe rejected the checkout request. Check the Stripe keys in .env and try again.');
        }

        $request->session()->put('checkout_plan', 'review');

        return redirect($url);
    }
}
