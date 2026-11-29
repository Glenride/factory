@extends('layouts.app')

@section('title', $issue->title . ' · Day-2 Ops')

@section('content')
    <h1>{{ $issue->title }}</h1>
    <p class="muted">{{ $workspace->name }} · score {{ $issue->score }} · type {{ $issue->type }} · status {{ str_replace('_', ' ', $issue->status) }}</p>

    <div class="card">
        <div class="stats">
            <div class="stat"><strong>{{ $issue->score }}</strong> score</div>
            <div class="stat"><strong>{{ $issue->severity }}</strong> severity</div>
            <div class="stat"><strong>{{ $issue->impact }}</strong> impact</div>
            <div class="stat"><strong>{{ $issue->effort }}</strong> effort</div>
        </div>
        <p>Score = severity × 3 + impact × 2 − effort, recomputed every time the issue is saved.</p>
        @if ($issue->notes)
            <p>{{ $issue->notes }}</p>
        @endif
        <p class="muted">Owner: {{ $issue->owner_name ?? 'Unassigned' }} · captured {{ $issue->created_at->toDateString() }}</p>
        <div class="row">
            <a class="button" href="{{ route('issues.edit', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}">Edit issue</a>
            <form method="post" action="{{ route('issues.destroy', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}">
                @csrf
                @method('delete')
                <button type="submit" class="button danger">Delete issue</button>
            </form>
            <a class="button secondary" href="{{ route('triage', ['workspace' => $workspace->id]) }}">Back to triage</a>
        </div>
    </div>

    <div class="card">
        <h2>Ship a patch for this issue</h2>
        <p class="muted">Recording a patch sets the issue to resolved and writes the note to the patch log.</p>
        <form method="post" action="{{ route('patches.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <input type="hidden" name="issue_id" value="{{ $issue->id }}">
            <div class="row">
                <label for="patch_note">Patch note</label>
                <input id="patch_note" name="patch_note" required maxlength="500">
            </div>
            <div class="row">
                <label for="shipped_at">Shipped on</label>
                <input id="shipped_at" name="shipped_at" type="date" value="{{ now()->toDateString() }}">
            </div>
            <button type="submit" class="button">Record patch</button>
        </form>
    </div>

    <div class="card">
        <h2>Patch log for this issue</h2>
        @if ($issue->patches->isEmpty())
            <p class="muted">No patches recorded yet.</p>
        @else
            <ul>
                @foreach ($issue->patches as $patch)
                    <li>{{ $patch->shipped_at->toDateString() }} — {{ $patch->patch_note }}</li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
