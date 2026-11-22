@extends('layouts.app')

@section('title', 'Sprint worksheet')

@section('content')
    <div class="card">
        <h2>{{ $sprint->chosen_path }}</h2>
        <p class="muted">
            Status: <strong>{{ $sprint->status }}</strong>
            @if ($sprint->bruise)
                · from bruise “{{ $sprint->bruise->input_text }}”
            @endif
        </p>
    </div>

    <div class="card">
        <h2>Decision brief</h2>
        <form method="POST" action="{{ route('sprint.update', $sprint) }}">
            @csrf
            @method('PATCH')

            <label for="chosen_path">Chosen path</label>
            <input type="text" id="chosen_path" name="chosen_path" value="{{ $sprint->chosen_path }}" required>

            <label for="decision_brief">The decision you are owning</label>
            <textarea id="decision_brief" name="decision_brief" rows="5" required
                      placeholder="What decision will you make, for whom, and what do you recommend?">{{ $sprint->decision_brief }}</textarea>

            <label for="evidence">Evidence</label>
            <textarea id="evidence" name="evidence" rows="4"
                      placeholder="What you have seen that makes this the real problem">{{ $sprint->evidence }}</textarea>

            <label for="weekly_experiment">Weekly experiment</label>
            <textarea id="weekly_experiment" name="weekly_experiment" rows="4"
                      placeholder="One thing to run this week">{{ $sprint->weekly_experiment }}</textarea>

            <label for="due_date">Due date</label>
            <input type="text" id="due_date" name="due_date" value="{{ $sprint->due_date?->toDateString() }}" placeholder="2026-12-01">

            <div class="row" style="margin-top: 14px;">
                <button type="submit" class="button">Save worksheet</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Finish the sprint</h2>
        <form method="POST" action="{{ route('sprint.submit', $sprint) }}">
            @csrf
            <button type="submit" class="button">Submit for review</button>
        </form>
        <a class="button secondary" href="{{ route('sprint.pdf', $sprint) }}">Download PDF</a>
        <p class="muted">The PDF is rendered from the saved fields in <code>app_08_sprints</code>.</p>
    </div>
@endsection
