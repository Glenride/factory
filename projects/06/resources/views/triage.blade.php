@extends('layouts.app')

@section('title', 'Triage · Day-2 Ops')

@section('content')
    <h1>Triage the queue</h1>
    <p class="muted">{{ $workspace->name }} · {{ $issues->count }} issue(s) ranked by score, highest first</p>

    <div class="card">
        <form method="get" action="{{ route('triage') }}" class="row">
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <label for="type">Type</label>
            <select id="type" name="type">
                <option value="">All</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                <option value="open" @selected(request('status') === 'open')>Open only</option>
                <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
            </select>
            <button type="submit" class="button secondary">Apply filter</button>
        </form>
    </div>

    @if ($issues->isEmpty())
        <div class="card">
            <p class="muted">No issues match this filter. <a href="{{ route('issues.index', ['workspace' => $workspace->id]) }}">Capture one</a>.</p>
        </div>
    @else
        <div class="card">
            <ol>
                @foreach ($issues as $issue)
                    <li>
                        <strong>{{ $issue->title }}</strong> — {{ $issue->type }}, score {{ $issue->score }} · {{ str_replace('_', ' ', $issue->status) }} · {{ $issue->owner_name ?? 'Unassigned' }}
                        <div class="row">
                            <a class="button secondary" href="{{ route('issues.show', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}">Open</a>
                            <form method="post" action="{{ route('triage.assign', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}" class="inline">
                                @csrf
                                <input name="owner_name" value="{{ $issue->owner_name ?? 'Assign to' }}" maxlength="120">
                                <button type="submit" class="button">Assign</button>
                            </form>
                            <form method="post" action="{{ route('triage.resolve', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}" class="inline">
                                @csrf
                                <input name="patch_note" value="Patch note for {{ $issue->title }}" maxlength="500">
                                <button type="submit" class="button">Ship patch</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ol>
            <p class="muted">Free plan keeps {{ $limits['history'] }} status-history entries. Upgrade to Day-2 Starter for unlimited history.</p>
        </div>
    @endif
@endsection
