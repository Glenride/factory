@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <div class="card">
        <h2>Sign in to {{ config('theme.name') }}</h2>
        <p class="muted">Sign-in is handled by Albert Pass by Glenride — email, social login, magic links, passkeys, and SSO. There is no password stored here.</p>
        @if (! $configured)
            <p class="flag">Sign-in isn't set up yet.</p>
            <p class="muted">Add WORKOS_CLIENT_ID and WORKOS_API_KEY to this app's <code>.env</code> (WorkOS Dashboard → Applications → Albert Pass), then register this app's callback URL there.</p>
        @endif
        <div class="row" style="margin-top: 16px;">
            <a class="button" href="{{ route('auth.start') }}">Continue with Albert Pass</a>
            <a class="button secondary" href="{{ route('home') }}">Back to home</a>
        </div>
    </div>
@endsection
