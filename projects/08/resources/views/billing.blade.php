@extends('layouts.app')

@section('title', 'Billing')

@section('content')
    <div class="card">
        <h2>Plan</h2>
        <p>Current plan: <strong>{{ ucfirst($user->plan) }}</strong>
            @if ($user->hasPaidAccess())
                — sprint worksheet, PDF export and review booking are unlocked.
            @else
                — paid features are locked.
            @endif
        </p>

        @if ($user->stripe_payment_id)
            <p class="muted">Last payment: <code>{{ $user->stripe_payment_id }}</code></p>
            @if ($user->stripe_receipt_url)
                <div class="row" style="margin-top: 10px;">
                    <a class="button secondary" href="{{ $user->stripe_receipt_url }}">View Stripe receipt</a>
                    <a class="button secondary" href="{{ $user->stripe_receipt_url }}">Request a refund</a>
                </div>
                <p class="muted">A refund recorded by Stripe moves this account back to Free and locks the paid features.</p>
            @endif
        @endif
    </div>

    <div class="card">
        <h2>One-time plans</h2>

        @if (! $configured)
            <p class="muted">
                Checkout is not wired yet: set <code>STRIPE_SECRET</code>,
                <code>STRIPE_PRICE_SPRINT</code> and <code>STRIPE_PRICE_REVIEW</code> in this
                app's <code>.env</code>, then point the Stripe webhook at
                <code>/stripe/webhook</code>. Until then the checkout buttons stay off and
                nothing is charged.
            </p>
        @endif

        <table style="width:100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Plan</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Price</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Unlocks</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Checkout</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $plan)
                    <tr>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $plan->name }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $plan->price() }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">
                            {{ $plan->name === 'Sprint' ? 'Sprint worksheet + PDF export' : ($plan->name === 'Review' ? 'Review slot booking' : 'Nothing') }}
                        </td>
                        <td style="border-bottom:1px solid #e5e7eb;">
                            @if ($configured && strtolower($plan->name) !== 'free')
                                <form method="POST" action="{{ route('billing.checkout') }}">
                                    @csrf
                                    <input type="hidden" name="plan" value="{{ strtolower($plan->name) }}">
                                    <button type="submit" class="button">Pay with Stripe</button>
                                </form>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
