@extends('layouts.app')

@section('title', ($issue ? 'Edit issue' : 'New issue') . ' · Day-2 Ops')

@section('content')
    <h1>{{ $issue ? 'Edit issue #' . $issue->id : 'Capture an issue' }}</h1>
    <p class="muted">{{ $workspace->name }} · classification and scoring run server-side on save</p>

    <div class="card">
        <form method="post" action="{{ $issue ? route('issues.update', ['issue' => $issue->id, 'workspace' => $workspace->id]) : route('issues.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">

            <div class="row">
                <label for="title">Issue</label>
                <input id="title" name="title" value="{{ $issue?->title }}" required maxlength="255">
            </div>

            <div class="row">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">Auto-classify from keywords</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected($issue?->type === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
                <label for="severity">Severity</label>
                <select id="severity" name="severity" required>
                    @foreach ($severities as $severity)
                        <option value="{{ $severity }}" @selected($issue?->severity === $severity)>{{ ucfirst($severity) }}</option>
                    @endforeach
                </select>
                <label for="impact">Impact</label>
                <select id="impact" name="impact" required>
                    @foreach ($impacts as $impact)
                        <option value="{{ $impact }}" @selected($issue?->impact === $impact)>{{ ucfirst($impact) }}</option>
                    @endforeach
                </select>
                <label for="effort">Effort</label>
                <select id="effort" name="effort" required>
                    @foreach ($efforts as $effort)
                        <option value="{{ $effort }}" @selected($issue?->effort === $effort)>{{ ucfirst($effort) }}</option>
                    @endforeach
                </select>
            </div>

            @if ($issue)
                <div class="row">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($issue->status === $status)>{{ str_replace('_', ' ', $status) }}</option>
                        @endforeach
                    </select>
                    <label for="owner_name">Owner</label>
                    <input id="owner_name" name="owner_name" value="{{ $issue->owner_name }}" maxlength="120">
                </div>
            @endif

            <div class="row">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" maxlength="2000">{{ $issue?->notes }}</textarea>
            </div>

            <div class="row">
                <button type="submit" class="button">{{ $issue ? 'Save changes' : 'Capture issue' }}</button>
                <a class="button secondary" href="{{ route('issues.index', ['workspace' => $workspace->id]) }}">Back to queue</a>
            </div>
        </form>
    </div>

    @if ($issue)
        <div class="card">
            <h2>Current score</h2>
            <p>{{ $issue->score }} = severity {{ $issue->severity }} × 3 + impact {{ $issue->impact }} × 2 − effort {{ $issue->effort }}</p>
            <p class="muted">Type: {{ $issue->type }}</p>
        </div>
    @endif
@endsection
