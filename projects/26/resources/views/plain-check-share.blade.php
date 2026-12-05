@extends('layouts.app')

@section('title', 'Plain check result')

@section('content')
    <section class="hero">
        <div class="score-block">
            <span class="score-number">{{ $score }}</span>
            <h1>My page scored {{ $score }} {{ $score === 1 ? 'buzzword' : 'buzzwords' }}.</h1>
        </div>

        @if ($words->isNotEmpty())
            <p class="result-label">The words found</p>
            <ul class="replace-list" style="max-width: 620px;">
                @foreach ($words as $word)
                    <li><span class="word">{{ $word }}</span></li>
                @endforeach
            </ul>
        @else
            <p class="lede">No buzzwords found. It reads like a person wrote it.</p>
        @endif

        <div class="cta-row" style="margin-top: 28px;">
            <a class="button" href="{{ route('plain-check') }}">Check your own page</a>
            <a class="button secondary" href="{{ route('pricing') }}">Want me to fix it? $299, live in a day.</a>
        </div>
    </section>
@endsection
