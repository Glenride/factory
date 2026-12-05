@extends('layouts.app')

@section('title', 'Plain check result')

@section('content')
    <section class="hero" style="padding-top: 48px;">
        <p class="eyebrow">Plain check</p>
        <div class="score-number">{{ $score }}</div>
        <h1>My page scored {{ $score }} {{ $score === 1 ? 'buzzword' : 'buzzwords' }}.</h1>

        @if ($words->isNotEmpty())
            <p class="muted">The words found, and the reason to cut them:</p>
            <ul class="replace-list">
                @foreach ($words as $word)
                    <li><span class="word">{{ $word }}</span></li>
                @endforeach
            </ul>
        @else
            <p class="lede">No buzzwords found. It reads like a person wrote it.</p>
        @endif

        <div class="row" style="margin-top: 24px;">
            <a class="button" href="{{ route('plain-check') }}">Check your own page</a>
            <a class="button secondary" href="{{ route('pricing') }}">Want me to fix it? $299, live in a day.</a>
        </div>
    </section>
@endsection
