@extends('layouts.app')

@section('content')
    {{-- 1. Hero: headline, one line, one CTA. Detail lives in the collapsible. --}}
    <section class="hero">
        <div class="hero-mark" aria-hidden="true"></div>
        <h1>A web page that sounds like a person wrote it.</h1>
        <p class="hero-line">I build a one-page site for your one service. No buzzwords. Live in a day. $299.</p>
        <div class="cta-row">
            <a class="button" href="{{ route('plain-check') }}">Send me your current page — free before/after</a>
        </div>
        <details class="more">
            <summary>Why a plain page works</summary>
            <p>Your site looks like everyone else's, and visitors can tell. I cut the hype, say what you sell and what it costs, and put your email where they can find it.</p>
        </details>
    </section>

    {{-- 2. Before / after --}}
    <section class="section" id="before-after">
        <div class="section-head">
            <h2>The same page, before and after.</h2>
            <p>One sells. The other sounds like every site an AI built this week.</p>
        </div>
        <div class="ba">
            <div class="ba-panel">
                <p class="ba-label">Before — 14 buzzwords <span class="score-chip">14</span></p>
                <p>Our <mark>revolutionary</mark> <mark>AI-powered</mark> <mark>platform</mark> will <mark>unlock</mark> <mark>growth</mark> for your <mark>premium</mark> brand. A <mark>game-changing</mark> <mark>solution</mark> to <mark>optimize</mark> your <mark>funnel</mark>, <mark>scale</mark> <mark>conversion</mark>, and sharpen your <mark>cutting-edge</mark> <mark>branding</mark>.</p>
                <p class="muted small ba-foot">Nothing here says what is sold, what it costs, or how to buy it.</p>
            </div>
            <div class="ba-panel after">
                <p class="ba-label">After — 0 buzzwords <span class="score-chip good">0</span></p>
                @if ($sample)
                    <h3>{{ $sample->title }}</h3>
                    <p>{{ $sample->offer }}</p>
                    <p>Who it is for: {{ $sample->audience }}</p>
                    <p>Why it matters: {{ $sample->why }}</p>
                    <p>{{ $sample->proof }}</p>
                    <p>{{ $sample->cta }}</p>
                    <p class="muted small">Contact: {{ $sample->contact }}</p>
                @else
                    <h3>I build plain pages for makers who hate marketing</h3>
                    <p>A one-page site that sells one service.</p>
                    <p>Who it is for: Indie makers, consultants, and small businesses.</p>
                    <p>Why it matters: Plain pages feel real; polished pages feel like AI slop.</p>
                    <p>Built in under 1 hour.</p>
                    <p class="muted small">Contact: maya@example.com</p>
                @endif
            </div>
        </div>
    </section>

    {{-- 3. Free Plain check: the front door --}}
    <section class="section" id="plain-check">
        <div class="section-head">
            <h2>Check your page first. It's free.</h2>
            <p>Paste your page text. The score counts the buzzwords and shows a plainer way to say each one.</p>
        </div>
        <form class="check-form" method="POST" action="{{ route('plain-check.run') }}">
            @csrf
            <label for="landing-text">Your page text</label>
            <textarea id="landing-text" name="text" rows="5" required placeholder="Paste the words from your page here."></textarea>
            <div class="row">
                <button type="submit" class="button">Run the Plain check</button>
                <a class="button quiet" href="{{ route('plain-check') }}">Open the full check</a>
            </div>
        </form>
    </section>

    {{-- 4. How it works: stacked hairline rows, not a card grid --}}
    <section class="section" id="how-it-works">
        <div class="section-head">
            <h2>Four steps. One day.</h2>
        </div>
        <div class="rows">
            <div class="row-item">
                <span class="row-num">01</span>
                <div><h3>Send the facts</h3><p>A few lines about your service.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">02</span>
                <div><h3>Get a plain draft</h3><p>Plus the list of words I cut, and why.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">03</span>
                <div><h3>Fix the facts</h3><p>You correct anything I got wrong.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">04</span>
                <div><h3>Go live</h3><p>The page ships, and the HTML file is yours to host anywhere.</p></div>
            </div>
        </div>
    </section>

    {{-- 5. What you get --}}
    <section class="section" id="what-you-get">
        <div class="section-head">
            <h2>What you get</h2>
        </div>
        <div class="rows">
            <div class="row-item">
                <span class="row-num">A</span>
                <div><h3>A live page at a real URL</h3><p>Your one service, on one page, up in a day.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">B</span>
                <div><h3>The HTML file</h3><p>Yours to keep. Host it anywhere, change it any time.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">C</span>
                <div><h3>The cut list</h3><p>Every word I removed, and why.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">D</span>
                <div><h3>One round of fact corrections</h3><p>You check the facts. I fix what I got wrong.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">E</span>
                <div><h3>Proof numbers</h3><p>Page views and contact messages for the last 14 days, in your dashboard.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">F</span>
                <div><h3>Share card</h3><p>Title, description, and a 1200×630 image when someone shares your link.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">G</span>
                <div><h3>Contact routing</h3><p>The contact form emails you, and every message is saved.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">H</span>
                <div><h3>30-day tweak</h3><p>One tweak request in the 30 days after your page goes live.</p></div>
            </div>
            <div class="row-item">
                <span class="row-num">I</span>
                <div><h3>Your own domain</h3><p>Download the HTML file and follow the three-step guide to point your domain at it.</p></div>
            </div>
        </div>
    </section>

    {{-- 6. Pricing: two rows, one price that is not zero --}}
    <section class="section" id="pricing">
        <div class="section-head">
            <h2>Two prices. One of them is free.</h2>
        </div>
        <div class="price-rows">
            @foreach ($plans as $plan)
                <div class="price-row">
                    <div>
                        <p class="price-name">{{ $plan->name }}@if ($plan->price_cents > 0) — Plain Page in a Day @endif</p>
                        <p class="price-amount">{{ $plan->price() }}</p>
                        <p class="price-note">@if ($plan->price_cents > 0) one-time, paid through Stripe @else no card, no sign-in @endif</p>
                    </div>
                    <ul>
                        @if ($plan->price_cents > 0)
                            <li>One page for one service, rewritten plain</li>
                            <li>Live at a real URL in a day</li>
                            <li>HTML file and the cut list included</li>
                        @else
                            <li>The Plain check, as often as you like</li>
                            <li>One draft page of your own</li>
                            <li>The banned-word rules, in the open</li>
                        @endif
                    </ul>
                    <div class="price-action">
                        @if ($plan->price_cents > 0)
                            <a class="button" href="{{ route('pricing') }}">Get the Build — $299</a>
                        @else
                            <a class="button secondary" href="{{ route('plain-check') }}">Run the free check</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 7. Final call --}}
    <section class="section">
        <div class="section-head">
            <h2>Send me your current page. I'll show you a before/after, free.</h2>
        </div>
        <div class="cta-row">
            <a class="button" href="{{ route('plain-check') }}">Start with the free check</a>
        </div>
        @include('partials.email-capture', ['source' => 'landing'])
    </section>
@endsection
