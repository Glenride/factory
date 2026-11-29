@extends('layouts.app')

@section('title', 'Path explorer')

@section('content')
    <div class="card">
        <h2>Your bruise</h2>
        <p>“{{ $input }}”</p>
        @if ($bruise)
            <p class="muted">Saved on {{ $bruise->created_at->toDateString() }}. Matched rule:
                {{ $rule ? $rule->keyword_match : 'default' }}</p>
        @else
            <p class="muted">Not saved — this is a guest lookup. <a href="{{ route('auth.start') }}">Sign in with WorkOS</a> to keep it.</p>
        @endif
    </div>

    <div class="card">
        <h2>What the pattern-matching part was</h2>
        <p>{{ $rule ? $rule->pattern_part : 'Routine retrieval, templating, sorting, summarizing.' }}</p>
        <h2>What still needs a person</h2>
        <p>{{ $rule ? $rule->human_part : 'Judgment, framing, tradeoffs, persuasion, coordination.' }}</p>
    </div>

    <div class="card">
        <h2>Three next moves</h2>
        <ol>
            @foreach ($moves as $move)
                <li>{{ $move }}</li>
            @endforeach
        </ol>
        <p><strong>This week's experiment:</strong> {{ $experiment }}</p>

        <div class="row" style="margin-top: 14px;">
            @if ($bruise)
                <form method="POST" action="{{ route('sprint.store') }}">
                    @csrf
                    <input type="hidden" name="bruise_id" value="{{ $bruise->id }}">
                    <input type="hidden" name="chosen_path" value="{{ $moves[0] ?? '' }}">
                    <button type="submit" class="button">Save as sprint</button>
                </form>
                <a class="button secondary" href="{{ route('reviews.index') }}">Schedule review</a>
            @endif
            <a class="button secondary" href="{{ route('home') }}">Try another bruise</a>
        </div>
    </div>
@endsection
