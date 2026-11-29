@extends('layouts.app')

@section('title', 'League settings')

@section('content')
    <div class="card">
        <h2>{{ $league->name }}</h2>
        <p class="meta">
            <span>Slug: <span class="number">{{ $league->slug }}</span></span>
            <span>Status: <span class="badge {{ $league->status }}">{{ $league->status }}</span></span>
            <span>Owner: {{ $league->owner_workos_id }}</span>
        </p>

        <form method="POST" action="{{ route('leagues.update', $league) }}">
            @csrf
            @method('PUT')
            <label for="name">League name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $league->name) }}" required>
            <div class="row" style="margin-top: 12px;">
                <button type="submit" class="button">Save name</button>
                <a class="button secondary" href="{{ route('leaderboard', ['league' => $league->slug]) }}">Leaderboard</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Members</h2>
        <table>
            <thead>
                <tr><th>Member</th><th>Role</th><th>Joined</th></tr>
            </thead>
            <tbody>
                @foreach ($members as $member)
                    <tr>
                        <td>{{ $member->workos_id }}</td>
                        <td>{{ $member->role }}</td>
                        <td>{{ $member->joined_at->toDateString() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form method="POST" action="{{ route('leagues.invite', $league) }}" class="row" style="margin-top: 14px;">
            @csrf
            <label for="email" style="margin:0">Invite by email</label>
            <input type="email" id="email" name="email" placeholder="member@example.com" required>
            <select id="role" name="role">
                <option value="member">member</option>
                <option value="owner">owner</option>
            </select>
            <button type="submit" class="button">Invite member</button>
        </form>

        <form method="POST" action="{{ route('leagues.remove', $league) }}" class="row" style="margin-top: 14px;">
            @csrf
            <label for="workos_id" style="margin:0">Remove member</label>
            <select id="workos_id" name="workos_id" required>
                @foreach ($members as $member)
                    <option value="{{ $member->workos_id }}">{{ $member->workos_id }}</option>
                @endforeach
            </select>
            <button type="submit" class="button danger">Remove member</button>
        </form>
    </div>

    <div class="card">
        <h2>Rule editor</h2>
        <p class="muted">The points each outcome awards. These are the numbers the leaderboard is computed from.</p>
        <form method="POST" action="{{ route('leagues.rules', $league) }}">
            @csrf
            @method('PUT')
            @foreach ($rules as $rule)
                <label for="points_{{ $rule->outcome }}">{{ ucfirst($rule->outcome) }}</label>
                <input type="number" id="points_{{ $rule->outcome }}" name="points[{{ $rule->outcome }}]"
                       value="{{ $rule->points }}" min="-1000" max="1000">
            @endforeach
            <div class="row" style="margin-top: 12px;">
                <button type="submit" class="button">Save rules</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Monthly report</h2>
        <p class="muted">Resolution report for this month, built from this league's claims and resolutions.</p>
        <div class="row">
            <a class="button" href="{{ route('leagues.report', $league) }}">Export this month's report (CSV)</a>
        </div>
        @if ($reports->isNotEmpty())
            <table>
                <thead>
                    <tr><th>Period</th><th>Created</th><th>CSV</th></tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr>
                            <td>{{ $report->period_start->toDateString() }} → {{ $report->period_end->toDateString() }}</td>
                            <td>{{ $report->created_at->toDateString() }}</td>
                            <td><a href="{{ $report->csv_url }}">download</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>League billing</h2>
        @if ($subscriptions->isEmpty())
            <p class="muted">No Stripe subscription attached to this league yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>Plan</th><th>Status</th><th>Stripe subscription</th><th>Started</th></tr>
                </thead>
                <tbody>
                    @foreach ($subscriptions as $subscription)
                        <tr>
                            <td>{{ $subscription->plan }}</td>
                            <td><span class="badge {{ $subscription->status }}">{{ $subscription->status }}</span></td>
                            <td class="mono">{{ $subscription->stripe_subscription_id ?? 'pending' }}</td>
                            <td>{{ $subscription->created_at->toDateString() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
