@extends('layouts.app')

@section('title', 'Claims with stakes')

@section('content')
    <div class="card">
        <h1>{{ config('theme.name') }}</h1>
        <p>{{ config('theme.tagline') }}</p>
        <p class="muted">Free takes are worthless. Here a claim only counts when someone puts a stake, a deadline, and a real name behind it — and a league decides whether it held up.</p>
        <div class="row" style="margin-top: 16px;">
            @auth
                <a class="button" href="{{ route('dashboard') }}">Go to dashboard</a>
            @else
                <a class="button" href="{{ route('login') }}">Sign in with Albert Pass</a>
            @endauth
            <a class="button secondary" href="{{ route('leaderboard') }}">View leaderboard</a>
            <a class="button secondary" href="{{ route('billing') }}">Pricing</a>
        </div>
    </div>

    <div class="card">
        <h2>How it works</h2>
        <ol>
            <li>Sign in with your real Albert Pass identity — no anonymous posting.</li>
            <li>Post a claim with a stake, a deadline, and a verification path (metric, deadline, public artifact, or third-party check).</li>
            <li>A league owner or member resolves it: Correct, False, Pending, or Unresolved.</li>
            <li>The scoring rules below move the points, and the leaderboard is recomputed server-side.</li>
        </ol>
        <h3>Scoring rules (stored in the database, editable in league settings)</h3>
        <table>
            <thead>
                <tr><th>Outcome</th><th>Simulated points</th></tr>
            </thead>
            <tbody>
                @foreach ($rules as $rule)
                    <tr>
                        <td>{{ ucfirst($rule->outcome) }}</td>
                        <td class="number">{{ $rule->points > 0 ? '+' : '' }}{{ $rule->points }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Public leaderboard preview</h2>
        @if ($topClaims->isEmpty())
            <p class="muted">No resolved claims on the ledger yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>Claim</th><th>Claimant</th><th>Stake</th><th>Deadline</th><th>Outcome</th></tr>
                </thead>
                <tbody>
                    @foreach ($topClaims as $claim)
                        <tr>
                            <td class="claim-text"><a href="{{ route('claims.show', $claim) }}">{{ $claim->claim_text }}</a></td>
                            <td>{{ $claim->claimant?->display_name ?? $claim->claimant_workos_id }}</td>
                            <td class="number">{{ $claim->stake_points }}</td>
                            <td>{{ $claim->deadline?->toDateString() ?? '—' }}</td>
                            <td><span class="badge {{ $claim->status }}">{{ $claim->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="muted">Read straight from <code>skin_claims</code> and <code>skin_points</code> in the shared database.</p>
        @endif
    </div>

    <div class="card">
        <h2>Plans</h2>
        <table>
            <thead>
                <tr><th>Plan</th><th>Price</th><th>What it unlocks</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>Free public league</td>
                    <td class="number">$0</td>
                    <td>The public sample league, seeded claims, and the leaderboard.</td>
                </tr>
                <tr>
                    <td>Community League</td>
                    <td class="number">$49/mo</td>
                    <td>Private league, custom rules, member invites, monthly resolution report.</td>
                </tr>
                <tr>
                    <td>Pilot League</td>
                    <td class="number">$49/mo</td>
                    <td>Same as Community League for the first named community test.</td>
                </tr>
            </tbody>
        </table>
        <p class="muted">Checkout runs through Stripe and only starts after you sign in.</p>
    </div>
@endsection
