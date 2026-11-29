@extends('layouts.app')

@section('title', 'Claim')

@section('content')
    <div class="card">
        <h2 class="claim-text">{{ $claim->claim_text }}</h2>

        <p class="meta">
            <span>Status: <span class="badge {{ $claim->status }}">{{ $claim->status }}</span></span>
            @if ($claim->isOverdue())
                <span class="badge overdue">overdue</span>
            @endif
            <span>Stake: <span class="number">{{ $claim->stake_points }}</span></span>
            <span>Deadline: <span class="number">{{ $claim->deadline?->toDateString() ?? 'none' }}</span></span>
            <span>Verification: {{ $claim->verification_method ?? 'not specified' }}</span>
        </p>

        <p class="muted">
            Claimant: {{ $claim->claimant?->display_name ?? $claim->claimant_workos_id }}
            · League: @if ($canViewLeague)<a href="{{ route('leagues.show', $claim->league) }}">{{ $claim->league->name }}</a>@else{{ $claim->league->name }}@endif
            · Posted {{ $claim->created_at->toDateString() }}
        </p>

        @if ($claim->evidence_note)
            <p class="muted">Evidence note: {{ $claim->evidence_note }}</p>
        @endif
    </div>

    <div class="card">
        <h2>Resolutions</h2>
        @if ($claim->resolutions->isEmpty())
            <p class="muted">No resolution yet. This claim is still open.</p>
        @else
            <table>
                <thead>
                    <tr><th>Outcome</th><th>Evidence</th><th>Resolved</th></tr>
                </thead>
                <tbody>
                    @foreach ($claim->resolutions as $resolution)
                        <tr>
                            <td><span class="badge {{ $resolution->outcome }}">{{ $resolution->outcome }}</span></td>
                            <td>
                                @if ($resolution->evidence_url)
                                    <a href="{{ $resolution->evidence_url }}">{{ $resolution->evidence_url }}</a>
                                @else
                                    <span class="muted">note only</span>
                                @endif
                            </td>
                            <td>{{ $resolution->resolved_at->toDateString() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($canResolve)
        <div class="card">
            <h2>Resolve this claim</h2>
            <p class="muted">
                Scoring rules in this league:
                @foreach ($rules as $rule)
                    <span class="number">{{ $rule->outcome }} {{ $rule->points > 0 ? '+' : '' }}{{ $rule->points }}</span>
                @endforeach
            </p>
            <form method="POST" action="{{ route('claims.resolve', $claim) }}">
                @csrf
                <label for="outcome">Outcome</label>
                <select id="outcome" name="outcome" required>
                    @foreach (App\Models\Rule::outcomes() as $outcome)
                        <option value="{{ $outcome }}">{{ ucfirst($outcome) }}</option>
                    @endforeach
                </select>
                <label for="evidence_url">Evidence (URL or note)</label>
                <input type="text" id="evidence_url" name="evidence_url" value="{{ old('evidence_url') }}">
                <div class="row" style="margin-top: 16px;">
                    <button type="submit" class="button">Resolve claim</button>
                </div>
            </form>
        </div>
    @endif

    <div class="card">
        <h2>Claim history</h2>
        <ul>
            @foreach ($claim->events as $event)
                <li class="muted">
                    {{ $event->event_type }} by {{ $event->actor_workos_id ?? 'system' }} on {{ $event->created_at->toDateString() }}
                </li>
            @endforeach
        </ul>
    </div>

    <div class="row">
        @if ($canEdit)
            <a class="button secondary" href="{{ route('claims.edit', $claim) }}">Edit claim</a>
        @endif
        @if ($canDelete)
            <form class="inline" method="POST" action="{{ route('claims.delete', $claim) }}"
                  onsubmit="return confirm('Remove this claim from the ledger?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button danger">Delete claim</button>
            </form>
        @endif
        <a class="button secondary" href="{{ route('leaderboard') }}">Back to leaderboard</a>
    </div>
@endsection
