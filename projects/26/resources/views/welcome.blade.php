@extends('layouts.app')

@section('content')
    {{-- 1. Hero --}}
    <section class="hero">
        <p class="eyebrow">Plain Page in a Day</p>
        <h1>A web page that sounds like a person wrote it.</h1>
        <p class="sub">I build a one-page site for your one service. No buzzwords. Live in a day. $299.</p>
        <p class="promise">Visitors believe you in ten seconds.</p>
        <p class="lede">Your site looks like everyone else's, and visitors can tell. I cut the hype, say what you sell and what it costs, and put your email where they can find it.</p>
        <div class="row">
            <a class="button" href="{{ route('plain-check') }}">Send me your current page — free before/after</a>
            <a class="button secondary" href="#how-it-works">See how it works</a>
        </div>
    </section>

    {{-- 2. Plain check front door --}}
    <section class="section" id="plain-check">
        <p class="eyebrow">Free, no sign-in</p>
        <h2>Check your page first. It's free.</h2>
        <p class="lede">Paste your page text. The score is a count of the buzzwords in it, marked, with a plainer way to say each one.</p>
        <form method="POST" action="{{ route('plain-check.run') }}">
            @csrf
            <label for="landing-text">Your page text</label>
            <textarea id="landing-text" name="text" rows="5" required placeholder="Paste the words from your page here."></textarea>
            <div class="row">
                <button type="submit" class="button">Run the Plain check</button>
                <a class="button secondary" href="{{ route('plain-check') }}">Open the full check</a>
            </div>
        </form>
    </section>

    {{-- 3. Before / after --}}
    <section class="section" id="before-after">
        <p class="eyebrow">Example</p>
        <h2>The same page, before and after.</h2>
        <p class="lede">One sells. The other sounds like every site an AI built this week.</p>
        <div class="ba-grid">
            <div class="ba-panel">
                <p class="ba-label bad">Before — 14 buzzwords</p>
                <p>Our <mark>revolutionary</mark> <mark>AI-powered</mark> <mark>platform</mark> will <mark>unlock</mark> <mark>growth</mark> for your <mark>premium</mark> brand. A <mark>game-changing</mark> <mark>solution</mark> to <mark>optimize</mark> your <mark>funnel</mark>, <mark>scale</mark> <mark>conversion</mark>, and sharpen your <mark>cutting-edge</mark> <mark>branding</mark>.</p>
                <p class="muted">Nothing here says what is sold, what it costs, or how to buy it.</p>
            </div>
            <div class="ba-panel after">
                <p class="ba-label">After — 0 buzzwords</p>
                @if ($sample)
                    <h3>{{ $sample->title }}</h3>
                    <p>{{ $sample->offer }}</p>
                    <p>Who it is for: {{ $sample->audience }}</p>
                    <p>Why it matters: {{ $sample->why }}</p>
                    <p>{{ $sample->proof }}</p>
                    <p>{{ $sample->cta }}</p>
                    <p>Contact: {{ $sample->contact }}</p>
                @else
                    <h3>I build plain pages for makers who hate marketing</h3>
                    <p>A one-page site that sells one service.</p>
                    <p>Who it is for: Indie makers, consultants, and small businesses.</p>
                    <p>Why it matters: Plain pages feel real; polished pages feel like AI slop.</p>
                    <p>Built in under 1 hour.</p>
                    <p>Email me at maya@example.com</p>
                    <p>Contact: maya@example.com</p>
                @endif
            </div>
        </div>
    </section>

    {{-- 4. How it works --}}
    <section class="section" id="how-it-works">
        <p class="eyebrow">How it works</p>
        <h2>Four steps. One day.</h2>
        <ol class="steps">
            <li><p>Send me a few lines about your service.</p></li>
            <li><p>I send a plain draft, plus a list of the words I cut and why.</p></li>
            <li><p>You fix any facts I got wrong.</p></li>
            <li><p>The page goes live. You also get the HTML file, so you can host it anywhere.</p></li>
        </ol>
    </section>

    {{-- 5. What you get --}}
    <section class="section" id="what-you-get">
        <p class="eyebrow">What you get</p>
        <h2>Everything, in writing.</h2>
        <ul class="get-list">
            <li><strong>A live page at a real URL</strong><span>Your one service, on one page, up in a day.</span></li>
            <li><strong>The HTML file</strong><span>Yours to keep. Host it anywhere, change it any time.</span></li>
            <li><strong>The cut list</strong><span>Every word I removed, and why, so you can see the work.</span></li>
            <li><strong>One round of fact corrections</strong><span>You check the facts. I fix what I got wrong.</span></li>
        </ul>
    </section>

    {{-- 6. Pricing --}}
    <section class="section" id="pricing">
        <p class="eyebrow">Pricing</p>
        <h2>Two prices. One of them is free.</h2>
        <div class="price-grid">
            @foreach ($plans as $plan)
                <div class="price-card @if ($plan->price_cents > 0) featured @endif">
                    <p class="price-name">{{ $plan->name }}@if ($plan->price_cents > 0) — Plain Page in a Day @endif</p>
                    <p class="price-amount">{{ $plan->price() }}</p>
                    <p class="price-note">@if ($plan->price_cents > 0) one-time, paid through Stripe @else no card, no sign-in @endif</p>
                    @if ($plan->price_cents > 0)
                        <ul>
                            <li>One page for one service, rewritten plain</li>
                            <li>Live at a real URL in a day</li>
                            <li>HTML file included</li>
                            <li>The list of words cut, and why</li>
                            <li>One round of fact corrections</li>
                        </ul>
                        <a class="button" href="{{ route('pricing') }}">Get the Build — $299</a>
                    @else
                        <ul>
                            <li>The Plain check, as often as you like</li>
                            <li>One draft page of your own</li>
                            <li>The banned-word rules, in the open</li>
                        </ul>
                        <a class="button secondary" href="{{ route('plain-check') }}">Run the free check</a>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. Final call --}}
    <section class="final-cta">
        <h2>Send me your current page. I'll show you a before/after, free.</h2>
        <div class="row">
            <a class="button" href="{{ route('plain-check') }}">Start with the free check</a>
        </div>
        @include('partials.email-capture', ['source' => 'landing'])
    </section>
@endsection
