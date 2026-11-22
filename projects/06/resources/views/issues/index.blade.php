@extends('layouts.app')

@section('title', 'Issues · Day-2 Ops')

@section('content')
    <h1>Issue queue</h1>
    <p class="muted">{{ $workspace->name }} · {{ $issues->count }} of {{ $workspace->issues()->count }} issue(s) shown · plan: {{ $plan }}</p>

    <div class="card">
        <form method="get" action="{{ route('issues.index') }}" class="row">
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <label for="severity">Severity</label>
            <select id="severity" name="severity">
                <option value="">All</option>
                @foreach ($severities as $severity)
                    <option value="{{ $severity }}" @selected(request('severity') === $severity)>{{ ucfirst($severity) }}</option>
                @endforeach
            </select>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ str_replace('_', ' ', $status) }}</option>
                @endforeach
            </select>
            <button type="submit" class="button secondary">Filter</button>
        </form>
    </div>

    <div class="card">
        <h2>Capture an issue</h2>
        <p class="muted">Type is assigned by keyword rules when you leave it blank, and the score is computed on save: severity × 3 + impact × 2 − effort.</p>
        <form method="post" action="{{ route('issues.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <div class="row">
                <label for="title">What is broken, unclear, or worth testing?</label>
                <input id="title" name="title" required maxlength="255">
            </div>
            <div class="row">
                <label for="severity">Severity</label>
                <select id="severity" name="severity" required>
                    @foreach ($severities as $severity)
                        <option value="{{ $severity }}">{{ ucfirst($severity) }}</option>
                    @endforeach
                </select>
                <label for="impact">Impact</label>
                <select id="impact" name="impact" required>
                    @foreach ($impacts as $impact)
                        <option value="{{ $impact }}">{{ ucfirst($impact) }}</option>
                    @endforeach
                </select>
                <label for="effort">Effort</label>
                <select id="effort" name="effort" required>
                    @foreach ($efforts as $effort)
                        <option value="{{ $effort }}">{{ ucfirst($effort) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" maxlength="2000"></textarea>
            </div>
            <button type="submit" class="button">Capture issue</button>
        </form>
    </div>

    @if ($issues->isEmpty())
        <div class="card">
            <p class="muted">Nothing captured yet for {{ $workspace->name }}. Add the first issue above.</p>
        </div>
    @else
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Issue</th>
                        <th>Type</th>
                        <th class="num">Score</th>
                        <th>Severity</th>
                        <th>Impact</th>
                        <th>Effort</th>
                        <th>Status</th>
                        <th>Owner</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($issues->sortBy('score')->reverse() as $issue)
                        <tr>
                            <td><a href="{{ route('issues.show', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}">{{ $issue->title }}</a></td>
                            <td>{{ $issue->type }}</td>
                            <td class="num">{{ $issue->score }}</td>
                            <td>{{ $issue->severity }}</td>
                            <td>{{ $issue->impact }}</td>
                            <td>{{ $issue->effort }}</td>
                            <td>{{ str_replace('_', ' ', $issue->status) }}</td>
                            <td>{{ $issue->owner_name ?? 'Unassigned' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="muted">Free plan holds {{ $limits['issues'] }} issues. {{ $workspace->issues()->count }} captured.</p>
        </div>
    @endif
@endsection
