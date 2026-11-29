@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <h2>{{ $user->display_name }}</h2>
        <p class="muted">{{ $user->email }} · role {{ $user->role }} · on the ledger since {{ $user->created_at->toDateString() }}</p>
        <div class="row" style="margin-top: 12px;">
            <a class="button" href="{{ route('claims.create') }}">New claim</a>
            <a class="button secondary" href="{{ route('leaderboard') }}">Leaderboard</a>
        </div>
    </div>

    <div class="card">
        <h2>League overview</h2>
        @if ($league)
            <p><strong>{{ $league->name }}</strong>
                <span class="badge {{ $league->status }}">{{ $league->status }}</span></p>
            <p class="meta">
                <span>Members: <span class="number">{{ $memberCount }}</span></span>
                <span>Next deadline: <span class="number">{{ $nextDeadline?->toDateString() ?? 'none' }}</span></span>
                <span>Your points: <span class="number">{{ $myPoints?->points ?? 0 }}</span></span>
            </p>
            <p class="muted">
                @if ($league->isMember($user->workos_id) || $league->isOwner($user->workos_id))
                    <a href="{{ route('leagues.show', $league) }}">League settings</a> ·
                @else
                    <span class="muted">League settings are open to league members only</span> ·
                @endif
                <a href="{{ route('leaderboard', ['league' => $league->slug]) }}">Leaderboard for this league</a>
            </p>
        @else
            <p class="muted">No league yet. Subscribe to a Community League to get your own private league.</p>
            <p><a href="{{ route('billing') }}">Billing</a></p>
        @endif
    </div>

    <div class="card">
        <h2>My claims</h2>
        @if ($myClaims->isEmpty())
            <p class="muted">No claims on the ledger yet. Post one — a stake and a deadline make it real.</p>
        @else
            <table>
                <thead>
                    <tr><th>Claim</th><th>Stake</th><th>Deadline</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($myClaims as $claim)
                        <tr>
                            <td class="claim-text"><a href="{{ route('claims.show', $claim) }}">{{ $claim->claim_text }}</a></td>
                            <td class="number">{{ $claim->stake_points }}</td>
                            <td>{{ $claim->deadline?->toDateString() ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $claim->status }}">{{ $claim->status }}</span>
                                @if ($claim->isOverdue())
                                    <span class="badge overdue">overdue</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Recent resolutions</h2>
        @if (empty($recentResolutions))
            <p class="muted">Nothing resolved in this league yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>Claim</th><th>Outcome</th><th>Evidence</th><th>Resolved</th></tr>
                </thead>
                <tbody>
                    @foreach ($recentResolutions as $resolution)
                        <tr>
                            <td class="claim-text">{{ $resolution->claim?->claim_text }}</td>
                            <td><span class="badge {{ $resolution->outcome }}">{{ $resolution->outcome }}</span></td>
                            <td>
                                @if ($resolution->evidence_url)
                                    <a href="{{ $resolution->evidence_url }}">{{ $resolution->evidence_url }}</a>
                                @else
                                    <span class="muted">no evidence recorded</span>
                                @endif
                            </td>
                            <td>{{ $resolution->resolved_at->toDateString() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Subscription</h2>
        @if ($subscription)
            <p>Status: <strong>{{ $subscription->stripe_status }}</strong></p>
            <p><a href="{{ route('billing') }}">Billing</a></p>
        @else
            <p class="muted">No Stripe subscription yet. The public sample league is free.</p>
            <p><a href="{{ route('billing') }}">See plans</a></p>
        @endif
    </div>
@endsection
