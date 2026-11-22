@extends('layouts.app')

@section('title', 'Billing · Day-2 Ops')

@section('content')
    <h1>Billing</h1>
    <p class="muted">Signed in as {{ auth()->user()->email }} · current plan: <span class="pill rust">{{ $plan }}</span></p>

    <div class="card">
        <h2>Plans</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Plan</th>
                    <th class="num">Price</th>
                    <th>What you get</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($plans as $key => $planConfig)
                    <tr>
                        <td>{{ $planConfig['label'] }}</td>
                        <td class="num">{{ $planConfig['price_display'] }}</td>
                        <td>
                            @php $cap = fn (int $limit): string => $limit >= 1000 ? 'unlimited' : (string) $limit; @endphp
                            {{ $cap($planConfig['limits']['issues']) }} issues,
                            {{ $cap($planConfig['limits']['metrics']) }} metric rows,
                            {{ $cap($planConfig['limits']['history']) }} history entries
                            @if ($planConfig['limits']['export']), CSV export @endif
                            @if ($planConfig['limits']['review']), ops review @endif
                        </td>
                        <td>
                            @if ($key === 'free')
                                <span class="pill plain">included</span>
                            @elseif ($plan === $key)
                                <span class="pill rust">active</span>
                            @else
                                <form method="post" action="{{ route('billing.subscribe') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="plan" value="{{ $key }}">
                                    <button type="submit" class="button">Buy {{ $planConfig['label'] }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @unless ($stripeConfigured)
            <p class="muted">Stripe is not configured. Set STRIPE_SECRET plus STRIPE_PRICE_DAY2_STARTER and STRIPE_PRICE_OPS_REVIEW in .env before purchases can be taken.</p>
        @endunless
    </div>

    <div class="card">
        <h2>Purchases</h2>
        @if ($entitlements->isEmpty())
            <p class="muted">No purchases on this account yet.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Plan</th>
                        <th>Purchased</th>
                        <th>Status</th>
                        <th>Stripe payment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entitlements as $entitlement)
                        <tr>
                            <td>{{ config('day2.plans')[$entitlement->plan]['label'] ?? $entitlement->plan }}</td>
                            <td>{{ $entitlement->purchased_at ? $entitlement->purchased_at->toDateString() : '—' }}</td>
                            <td>{{ $entitlement->status }}</td>
                            <td class="num">{{ $entitlement->stripe_payment_intent_id ?? 'local' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($plan !== 'free')
                <div class="row">
                    <form method="post" action="{{ route('billing.refund') }}" class="inline">
                        @csrf
                        <button type="submit" class="button danger">Request a refund (30 days)</button>
                    </form>
                </div>
            @endif
        @endif
    </div>
@endsection
