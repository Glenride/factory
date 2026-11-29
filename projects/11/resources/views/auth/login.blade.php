@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <div class="card">
        <h2>Sign in to {{ config('theme.name') }}</h2>
        <p class="muted">Sign-in is handled by WorkOS AuthKit through the shared Albert Pass application — email, social login, magic links, passkeys, and SSO. No password is stored here, and no claim can be posted anonymously.</p>
        <div class="row" style="margin-top: 16px;">
            <a class="button" href="{{ route('auth.start') }}">Continue with WorkOS</a>
            <a class="button secondary" href="{{ route('home') }}">Back to the ledger</a>
        </div>
    </div>
@endsection
