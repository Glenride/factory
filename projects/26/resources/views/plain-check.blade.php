@extends('layouts.app')

@section('title', 'Plain check')

@section('content')
    <section class="hero">
        <h1>Plain check</h1>
        <p class="hero-line">Paste your page text. Get a buzzword score, the words marked, and a plainer way to say each one.</p>
        <form class="check-form" method="POST" action="{{ route('plain-check.run') }}">
            @csrf
            <label for="text">Your page text</label>
            <textarea id="text" name="text" rows="8" required placeholder="Paste the words from your page here.">{{ old('text', $result['text'] ?? '') }}</textarea>
            <div class="row">
                <button type="submit" class="button">Run the check</button>
                <button type="submit" class="button secondary" formaction="{{ route('plain-check.rewrite') }}">Rewrite it plain</button>
            </div>
        </form>
    </section>

    @if ($result)
        <section class="section" id="result">
            <div class="score-block">
                <span class="score-number">{{ $result['score'] }}</span>
                <p class="score-line">Your page scored {{ $result['score'] }} {{ $result['score'] === 1 ? 'buzzword' : 'buzzwords' }}.</p>
            </div>

            @if ($result['score'] === 0)
                <p class="lede">No buzzwords found. It reads like a person wrote it.</p>
            @else
                <div class="result-grid">
                    <div>
                        <p class="result-label">Say it plainer</p>
                        <ul class="replace-list">
                            @foreach ($result['found'] as $item)
                                <li>
                                    <span class="word">{{ $item['word'] }}</span>
                                    <span class="count">{{ $item['count'] }}×</span>
                                    <span class="say">say: {{ $item['replacement'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <p class="result-label">Your text, marked</p>
                        <div class="check-text">{!! nl2br($result['highlighted']) !!}</div>
                    </div>
                </div>
            @endif

            @if (! empty($rewriteError))
                <div class="panel" style="margin-top: 28px;">
                    <h2 style="font-size: 26px;">Rewrite</h2>
                    <p class="lede">{{ $rewriteError }}</p>
                </div>
            @elseif (! empty($rewrite))
                <div class="panel" style="margin-top: 28px;" id="rewrite-result">
                    <h2 style="font-size: 26px;">Rewritten plain — score {{ $rewriteScore }}</h2>
                    <div class="check-text">{!! nl2br(e($rewrite)) !!}</div>
                </div>
            @endif

            @if ($result['score'] > 0)
                <div class="panel" style="margin-top: 28px;" id="share-result">
                    <h2 style="font-size: 26px;">Share your score</h2>
                    <p class="muted small">A copyable summary, and a page you can send:</p>
                    <div class="share-line">
                        <input type="text" readonly value="My page scored {{ $result['score'] }} {{ $result['score'] === 1 ? 'buzzword' : 'buzzwords' }}. Check yours: {{ $result['shareUrl'] }}">
                        <a class="button secondary" href="{{ $result['shareUrl'] }}">Open the shareable result</a>
                    </div>
                </div>
            @endif

            <div class="cta-row" style="margin-top: 32px;">
                <a class="button" href="{{ route('pricing') }}">Want me to fix it? $299, live in a day.</a>
            </div>

            @include('partials.email-capture', ['source' => 'plain_check'])
        </section>
    @endif
@endsection
