@extends('layouts.app')

@section('title', 'Plain check')

@section('content')
    <section class="hero" style="padding-top: 48px;">
        <p class="eyebrow">Free, no sign-in</p>
        <h1>Plain check</h1>
        <p class="lede">Paste your page text. Get a buzzword score and the words marked, with plainer replacements.</p>
        <form method="POST" action="{{ route('plain-check.run') }}">
            @csrf
            <label for="text">Your page text</label>
            <textarea id="text" name="text" rows="8" required placeholder="Paste the words from your page here.">{{ old('text', $result['text'] ?? '') }}</textarea>
            <div class="row">
                <button type="submit" class="button">Run the check</button>
            </div>
        </form>
    </section>

    @if ($result)
        <section class="section" id="result">
            <div class="score-block">
                <div class="score-number">{{ $result['score'] }}</div>
                <p class="score-line">Your page scored {{ $result['score'] }} {{ $result['score'] === 1 ? 'buzzword' : 'buzzwords' }}.</p>
                @if ($result['score'] === 0)
                    <p class="lede">No buzzwords found. It reads like a person wrote it.</p>
                @else
                    <p class="muted">The marked words, and a plainer way to say each one:</p>
                @endif
            </div>

            @if ($result['score'] > 0)
                <ul class="replace-list">
                    @foreach ($result['found'] as $item)
                        <li>
                            <span class="word">{{ $item['word'] }}</span>
                            <span class="count">{{ $item['count'] }}×</span>
                            <span class="say">say: {{ $item['replacement'] }}</span>
                        </li>
                    @endforeach
                </ul>

                <p class="eyebrow" style="margin-top: 28px;">Your text, marked</p>
                <div class="check-text">{!! nl2br($result['highlighted']) !!}</div>

                <div class="card" style="margin-top: 24px;" id="share-result">
                    <h2>Share your score</h2>
                    <p class="muted">A copyable summary, and a page you can send:</p>
                    <input type="text" readonly value="My page scored {{ $result['score'] }} {{ $result['score'] === 1 ? 'buzzword' : 'buzzwords' }}. Check yours: {{ $result['shareUrl'] }}">
                    <div class="row">
                        <a class="button secondary" href="{{ $result['shareUrl'] }}">Open the shareable result</a>
                    </div>
                </div>
            @endif

            <div class="row" style="margin-top: 28px;">
                <a class="button" href="{{ route('pricing') }}">Want me to fix it? $299, live in a day.</a>
            </div>

            @include('partials.email-capture', ['source' => 'plain_check'])
        </section>
    @endif
@endsection
