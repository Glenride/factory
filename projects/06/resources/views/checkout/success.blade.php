@extends('layouts.app')

@section('title', 'Checkout · Day-2 Ops')

@section('content')
    <h1>Checkout</h1>

    <div class="card">
        <h2>Plan: {{ $plan }}</h2>
        @if ($recorded)
            <p>Payment confirmed by Stripe. Your plan is active now.</p>
        @elseif ($error)
            <p class="muted">{{ $error }}</p>
        @else
            <p class="muted">Stripe is not configured, so this checkout could not be confirmed. Set STRIPE_SECRET (and the plan Price IDs) in .env.</p>
        @endif
        <div class="row">
            <a class="button" href="{{ route('billing.index') }}">Back to billing</a>
            <a class="button secondary" href="{{ route('dashboard.index') }}">Open dashboard</a>
        </div>
    </div>
@endsection
