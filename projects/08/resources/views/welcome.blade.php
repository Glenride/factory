@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="font-family: var(--font-display); margin: 0 0 6px;">{{ config('theme.name') }}</h1>
        <p>{{ config('theme.tagline') }}</p>
        <p class="muted">
            AI already does the pattern-matching part of your job. What is left is the part only you
            can do: framing the decision, choosing what matters, and explaining the tradeoff.
            Describe the work you are stuck on, and this app shows you the human part and one
            experiment to run this week.
        </p>

        <form method="POST" action="{{ route('bruise.match') }}">
            @csrf
            <label for="bruise_input">What is the work you are stuck on?</label>
            <input type="text" id="bruise_input" name="bruise_input" required
                   placeholder="I spend every Friday writing the status report nobody reads." style="max-width: 620px;">
            <label for="job_context">Job context (optional)</label>
            <input type="text" id="job_context" name="job_context"
                   placeholder="Support lead at a 40-person SaaS company" style="max-width: 620px;">
            <div class="row" style="margin-top: 14px;">
                <button type="submit" class="button">Find my real skill</button>
                <a class="button secondary" href="{{ route('rules') }}">See the rules</a>
            </div>
        </form>

        <p class="muted" style="margin-top: 12px;">
            @auth
                Your bruise is saved to your account.
            @else
                You can run one bruise without an account. <a href="{{ route('auth.start') }}">Sign in with WorkOS</a> to save it.
            @endauth
        </p>
    </div>

    @auth
        <div class="card">
            <h2>Your account</h2>
            <p>Plan: <strong>{{ Auth::user()->plan === 'free' ? 'Free' : ucfirst(Auth::user()->plan) }}</strong></p>
            <div class="row" style="margin-top: 12px;">
                <a class="button" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="button secondary" href="{{ route('billing') }}">Billing</a>
                <a class="button secondary" href="{{ route('settings') }}">Settings</a>
            </div>
        </div>
    @endauth
@endsection
