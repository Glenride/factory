@extends('layouts.app')

@section('title', 'Sign-in problem')

@section('content')
    <div class="card">
        <h2>Sign-in didn't finish</h2>
        <p>{{ $message }}</p>
        <p class="muted">No page or account was changed. The sign-in link may have expired, or the sign-in was cancelled before it reached {{ config('theme.name') }}.</p>
        <div class="row" style="margin-top: 16px;">
            <a class="button" href="{{ route('auth.start') }}">Try signing in again</a>
            <a class="button secondary" href="{{ route('home') }}">Back to home</a>
        </div>
    </div>
@endsection
