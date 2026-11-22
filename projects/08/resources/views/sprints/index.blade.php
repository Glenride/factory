@extends('layouts.app')

@section('title', 'Sprint worksheet')

@section('content')
    <div class="card">
        <h2>Sprint worksheet</h2>
        <p class="muted">Pick one path from a saved bruise and turn it into a decision brief with a
            weekly experiment. Unlocked by the Sprint plan.</p>

        @if ($sprints->isEmpty())
            <p class="muted">No sprint started yet.</p>
        @else
            <ul>
                @foreach ($sprints as $sprint)
                    <li>
                        <a href="{{ route('sprint.show', $sprint) }}">{{ $sprint->chosen_path }}</a>
                        <span class="muted">— {{ $sprint->status }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2>Start a sprint</h2>
        <form method="POST" action="{{ route('sprint.store') }}">
            @csrf
            <label for="bruise_id">From which saved bruise?</label>
            <select id="bruise_id" name="bruise_id" style="font: inherit; font-size: 14px; padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 8px;">
                @foreach ($bruises as $bruise)
                    <option value="{{ $bruise->id }}">{{ $bruise->input_text }}</option>
                @endforeach
            </select>
            <label for="chosen_path">Chosen path</label>
            <input type="text" id="chosen_path" name="chosen_path" required
                   placeholder="Move from report writer to decision-brief owner">
            <div class="row" style="margin-top: 12px;">
                <button type="submit" class="button">Start worksheet</button>
            </div>
        </form>
    </div>
@endsection
