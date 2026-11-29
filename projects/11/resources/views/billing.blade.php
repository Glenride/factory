@extends('layouts.app')

@section('title', 'Billing')

@section('content')
    <div class="card">
        <h2>Billing</h2>

        @if (! $billingConfigured)
            <p><strong>Billing isn't set up yet.</strong></p>
            <p class="muted">Add real Stripe keys and Price IDs to this app's <code>.env</code>
                (<code>STRIPE_KEY</code>, <code>STRIPE_SECRET</code>, <code>STRIPE_WEBHOOK_SECRET</code>,
                <code>STRIPE_PRICE_COMMUNITY</code>, <code>STRIPE_PRICE_PILOT</code>) and point the webhook at
                <code>{{ config('app.url') }}/stripe/webhook</code>. Until then checkout stays off rather than failing.</p>
        @endif

        <table>
            <thead>
                <tr><th>Plan</th><th>Price</th><th>What it unlocks</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Free public league</td>
                    <td class="number">$0</td>
                    <td>Public sample league, seeded claims, leaderboard.</td>
                </tr>
                @foreach ($plans as $plan => $label)
                    <tr>
                        <td>{{ $label }}</td>
                        <td class="number">$49/mo</td>
                        <td>Private league, custom rules, member invites, monthly report.</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Current subscription</h2>

        @if ($subscription)
            <p>Payment status: <strong>{{ $subscription->stripe_status }}</strong></p>
            <p class="muted">
                @if ($subscription->canceled())
                    Cancelled — access continues until {{ $subscription->ends_at?->toDateString() ?? 'the period end' }}.
                @elseif ($subscription->onTrial())
                    On trial until {{ $subscription->trial_ends_at?->toDateString() }}.
                @else
                    Paid — renews monthly (subscription started {{ $subscription->created_at->toDateString() }}).
                @endif
            </p>

            <div class="row" style="margin-top: 14px;">
                <form method="POST" action="{{ route('billing.portal') }}">
                    @csrf
                    <button type="submit" class="button">Manage billing in Stripe</button>
                </form>
                @if (! $subscription->canceled())
                    <form method="POST" action="{{ route('billing.cancel') }}"
                          onsubmit="return confirm('Cancel the subscription at the end of the billing period?');">
                        @csrf
                        <button type="submit" class="button danger">Cancel subscription</button>
                    </form>
                @endif
            </div>
        @else
            <p class="muted">No Stripe subscription yet. Start one to open a private league.</p>

            @if ($billingConfigured)
                <div class="row" style="margin-top: 14px;">
                    <form method="POST" action="{{ route('billing.subscribe') }}">
                        @csrf
                        <input type="hidden" name="plan" value="community">
                        <button type="submit" class="button">Subscribe — Community League $49/mo</button>
                    </form>
                    <form method="POST" action="{{ route('billing.subscribe') }}">
                        @csrf
                        <input type="hidden" name="plan" value="pilot">
                        <button type="submit" class="button">Subscribe — Pilot League $49/mo</button>
                    </form>
                </div>
            @endif
        @endif
    </div>

    <div class="card">
        <h2>Billing history</h2>
        @if ($leagueSubscriptions->isEmpty())
            <p class="muted">Nothing charged yet. Subscriptions appear here once Stripe confirms them.</p>
        @else
            <table>
                <thead>
                    <tr><th>League</th><th>Plan</th><th>Payment status</th><th>Stripe subscription</th><th>Started</th></tr>
                </thead>
                <tbody>
                    @foreach ($leagueSubscriptions as $leagueSubscription)
                        <tr>
                            <td>{{ $leagueSubscription->league?->name ?? '—' }}</td>
                            <td>{{ $leagueSubscription->plan }}</td>
                            <td><span class="badge {{ $leagueSubscription->status }}">{{ $leagueSubscription->status }}</span></td>
                            <td class="mono">{{ $leagueSubscription->stripe_subscription_id ?? 'awaiting Stripe webhook' }}</td>
                            <td>{{ $leagueSubscription->created_at->toDateString() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
