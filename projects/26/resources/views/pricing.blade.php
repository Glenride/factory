@extends('layouts.app')

@section('title', 'Pricing')

@section('content')
    <section class="hero">
        <h1>What you pay, and what it unlocks</h1>
        <p class="hero-line">Two prices. One of them is free. The paid one is a finished page, not a tool.</p>
    </section>

    <section class="section">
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
                            <li>One page for one service, rewritten with the banned-word method</li>
                            <li>Live at a real URL in a day</li>
                            <li>HTML file included, yours to host anywhere</li>
                            <li>The list of words cut, and why</li>
                            <li>One round of fact corrections</li>
                            <li>Copy review, build brief, export, more pages</li>
                            <li>Proof numbers: page views and contact messages, last 14 days</li>
                            <li>Share card: title, description, and a 1200×630 image</li>
                            <li>Contact routing: the form emails you, and every message is saved</li>
                            <li>30-day tweak window: one request after launch</li>
                            <li>A three-step guide to using your own domain</li>
                        @else
                            <li>The Plain check, as often as you like</li>
                            <li>One draft, one published page</li>
                            <li>The editor, the rules, settings</li>
                        @endif
                    </ul>
                    <div class="price-action">
                        @if ($plan->price_cents > 0)
                            @auth
                                <a class="button" href="{{ route('billing') }}">Get the Build — $299</a>
                            @else
                                <a class="button" href="{{ route('login') }}">Get the Build — $299</a>
                            @endauth
                        @else
                            <a class="button secondary" href="{{ route('plain-check') }}">Run the free check</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="panel" style="margin-top: 32px;">
            <p class="muted small" style="margin: 0;">The plain page starter is included with the $299 Build. Checkout runs through Stripe, and plan prices come from this app's Stripe products and Price IDs in <code>.env</code>.</p>
        </div>
    </section>
@endsection
