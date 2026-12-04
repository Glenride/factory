@extends('layouts.app')

@section('title', 'Pricing')

@section('content')
    <section class="hero" style="padding-top: 48px;">
        <p class="eyebrow">Pricing</p>
        <h1>What you pay, and what it unlocks</h1>
        <p class="lede">Two prices. One of them is free. The paid one is a finished page, not a tool.</p>

        <div class="price-grid">
            @foreach ($plans as $plan)
                <div class="price-card @if ($plan->price_cents > 0) featured @endif">
                    <p class="price-name">{{ $plan->name }}@if ($plan->price_cents > 0) — Plain Page in a Day @endif</p>
                    <p class="price-amount">{{ $plan->price() }}</p>
                    <p class="price-note">@if ($plan->price_cents > 0) one-time, paid through Stripe @else no card, no sign-in @endif</p>
                    @if ($plan->price_cents > 0)
                        <ul>
                            <li>One page for one service, rewritten with the banned-word method</li>
                            <li>Live at a real URL in a day</li>
                            <li>HTML file included, yours to host anywhere</li>
                            <li>The list of words cut, and why</li>
                            <li>One round of fact corrections</li>
                            <li>Copy review, build brief, export, more pages</li>
                        </ul>
                    @else
                        <ul>
                            <li>The Plain check, as often as you like</li>
                            <li>One draft, one published page</li>
                            <li>The editor, the rules, settings</li>
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="muted" style="margin-top: 20px;">The plain page starter is included with the $299 Build. Checkout runs through Stripe. Plan prices come from this app's Stripe products and Price IDs in <code>.env</code>.</p>

        @auth
            <div class="row"><a class="button" href="{{ route('billing') }}">Billing</a></div>
        @else
            <div class="row"><a class="button" href="{{ route('login') }}">Sign in to buy a plan</a></div>
        @endauth
    </section>
@endsection
