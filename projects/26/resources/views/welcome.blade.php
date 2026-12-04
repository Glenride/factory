@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>A web page that sounds like a person wrote it.</h1>
        <p>I build a one-page site for your one service. No buzzwords. Live in a day. $299.</p>
        <p>Your site looks like everyone else's, and visitors can tell. I cut the hype, say what you sell and what it costs, and put your email where they can find it.</p>
        <div class="row">
            <a class="button" href="{{ route('plain-check') }}">Run the free Plain check</a>
            @auth
                <a class="button secondary" href="{{ route('dashboard') }}">Go to dashboard</a>
            @else
                <a class="button secondary" href="{{ route('login') }}">Sign in</a>
            @endauth
            <a class="button secondary" href="{{ route('pricing') }}">Pricing</a>
        </div>
    </div>

    <div class="card">
        <h2>How it works</h2>
        <ol>
            <li>Send me a few lines about your service.</li>
            <li>I send a plain draft, plus a list of the words I cut and why.</li>
            <li>You fix any facts I got wrong.</li>
            <li>The page goes live. You also get the HTML file, so you can host it anywhere.</li>
        </ol>
        <p><a href="{{ route('plain-check') }}">Send me your current page. I'll show you a before/after, free.</a></p>
    </div>

    @if ($sample)
        <div class="card plain-page">
            <h2>Sample plain page</h2>
            <h1>{{ $sample->title }}</h1>
            <p>{{ $sample->offer }}</p>
            <p>Who it is for: {{ $sample->audience }}</p>
            <p>Why it matters: {{ $sample->why }}</p>
            <p>{{ $sample->proof }}</p>
            <p>{{ $sample->cta }}</p>
            <p>Contact: {{ $sample->contact }}</p>
        </div>
    @endif

    <div class="card">
        <h2>Plans</h2>
        <ul class="list">
            @foreach ($plans as $plan)
                <li>{{ $plan->name }} — {{ $plan->price() }} @if ($plan->price_cents > 0) one-time @endif</li>
            @endforeach
        </ul>
        <p class="muted">Free: the Plain check and one page. The $299 Build is Plain Page in a Day: one page for one service, rewritten with the banned-word method, live at a real URL, HTML file included.</p>
    </div>
@endsection
