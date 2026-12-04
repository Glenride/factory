@extends('layouts.app')

@section('title', 'Plain check')

@section('content')
    <div class="card">
        <h2>Plain check</h2>
        <p>Paste your page text. Get a buzzword score and the words marked, with plainer replacements. Free. No sign-in.</p>
        <form method="POST" action="{{ route('plain-check.run') }}">
            @csrf
            <label for="text">Your page text</label>
            <textarea id="text" name="text" rows="8" required>{{ old('text', $result['text'] ?? '') }}</textarea>
            <div class="row">
                <button type="submit" class="button">Run the check</button>
            </div>
        </form>
    </div>

    @if ($result)
        <div class="card">
            <h2>Your page scored {{ $result['score'] }} {{ $result['score'] === 1 ? 'buzzword' : 'buzzwords' }}.</h2>
            @if ($result['score'] === 0)
                <p>No buzzwords found. It reads like a person wrote it.</p>
            @else
                <p class="muted">The marked words, and a plainer way to say each one:</p>
                <ul class="list">
                    @foreach ($result['found'] as $item)
                        <li>{{ $item['word'] }} ({{ $item['count'] }}×) — say: {{ $item['replacement'] }}</li>
                    @endforeach
                </ul>
                <p>{!! nl2br($result['highlighted']) !!}</p>
            @endif
            <div class="row">
                <a class="button" href="{{ route('pricing') }}">Want it fixed for you? Plain Page in a Day — $299</a>
            </div>
        </div>
    @endif
@endsection
