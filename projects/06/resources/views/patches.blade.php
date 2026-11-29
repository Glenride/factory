@extends('layouts.app')

@section('title', 'Patch log · Day-2 Ops')

@section('content')
    <h1>Patch log</h1>
    <p class="muted">{{ $workspace->name }} · {{ $patches->count }} patch(es) recorded</p>

    <div class="card">
        <h2>Log a patch</h2>
        <form method="post" action="{{ route('patches.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <div class="row">
                <label for="patch_note">Patch note</label>
                <textarea id="patch_note" name="patch_note" required maxlength="2000"></textarea>
            </div>
            <div class="row">
                <label for="shipped_at">Shipped on</label>
                <input id="shipped_at" name="shipped_at" type="date" value="{{ now()->toDateString() }}" required>
                <label for="issue_id">Issue</label>
                <select id="issue_id" name="issue_id">
                    <option value="">No linked issue</option>
                    @foreach ($issues as $issue)
                        <option value="{{ $issue->id }}">{{ $issue->title }} (score {{ $issue->score }})</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="button">Log patch</button>
        </form>
    </div>

    @if ($patches->isEmpty())
        <div class="card">
            <p class="muted">Nothing shipped yet for {{ $workspace->name }}.</p>
        </div>
    @else
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Shipped</th>
                        <th>Issue</th>
                        <th>Patch note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($patches as $patch)
                        <tr>
                            <td>{{ $patch->shipped_at->toDateString() }}</td>
                            <td>
                                @if ($patch->issue)
                                    <a href="{{ route('issues.show', ['issue' => $patch->issue->id, 'workspace' => $workspace->id]) }}">{{ $patch->issue->title }}</a>
                                @else
                                    <span class="muted">General patch</span>
                                @endif
                            </td>
                            <td>{{ $patch->patch_note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="muted">Export the patch log from <a href="{{ route('settings.export.fixlist', ['workspace' => $workspace->id]) }}">fix-list.csv</a> when you are on a paid plan.</p>
        </div>
    @endif
@endsection
