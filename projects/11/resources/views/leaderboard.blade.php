@extends('layouts.app')

@section('title', 'Leaderboard')

@section('content')
    <div class="card">
        <h2>Leaderboard</h2>
        <p class="muted">Points come from <code>skin_points</code>, sorted by the league rules: highest points, then more resolved claims, then earlier deadline, then earlier claim.</p>

        <form method="GET" action="{{ route('leaderboard') }}" class="row">
            <label for="league" style="margin:0">League</label>
            <select id="league" name="league">
                <option value="">All leagues you can see</option>
                @foreach ($leagues as $league)
                    <option value="{{ $league->slug }}" {{ $filters['league'] === $league->slug ? 'selected' : '' }}>
                        {{ $league->name }}
                    </option>
                @endforeach
            </select>

            <label for="status" style="margin:0">Status</label>
            <select id="status" name="status">
                <option value="">Any status</option>
                @foreach (App\Models\Rule::outcomes() as $outcome)
                    <option value="{{ $outcome }}" {{ $filters['status'] === $outcome ? 'selected' : '' }}>{{ ucfirst($outcome) }}</option>
                @endforeach
            </select>

            <button type="submit" class="button">Filter</button>
            <a class="button secondary" href="{{ route('leaderboard.export', $filters) }}">Export CSV</a>
        </form>
    </div>

    <div class="card">
        <h2>Points table</h2>
        @if (empty($standings))
            <p class="muted">No points recorded for this filter yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>League</th><th>Points</th><th>Resolved</th><th>Claims</th><th>Next deadline</th></tr>
                </thead>
                <tbody>
                    @foreach ($standings as $index => $row)
                        <tr>
                            <td class="number">{{ $index + 1 }}</td>
                            <td>{{ $row->display_name ?? $row->workos_id }}</td>
                            <td>{{ $row->league_name }}</td>
                            <td class="number">{{ $row->points }}</td>
                            <td class="number">{{ $row->resolved_claims }}</td>
                            <td class="number">{{ $row->claim_count }}</td>
                            <td>{{ $row->earliest_deadline ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Claims in this view</h2>
        @if ($claims->isEmpty())
            <p class="muted">No claims match this filter.</p>
        @else
            <table>
                <thead>
                    <tr><th>Claim</th><th>Claimant</th><th>Stake</th><th>Deadline</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($claims as $claim)
                        <tr>
                            <td class="claim-text"><a href="{{ route('claims.show', $claim->id) }}">{{ $claim->claim_text }}</a></td>
                            <td>{{ $claim->claimant_workos_id }}</td>
                            <td class="number">{{ $claim->stake_points }}</td>
                            <td>{{ $claim->deadline }}</td>
                            <td><span class="badge {{ $claim->status }}">{{ $claim->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
