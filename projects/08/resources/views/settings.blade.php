@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="card">
        <h2>Account</h2>
        <p>Signed in through the shared Albert Pass WorkOS application.</p>
        <form method="POST" action="{{ route('settings.update') }}">
            @csrf
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ $user->name }}" required>
            <label for="email">Email</label>
            <input type="email" id="email" value="{{ $user->email }}" readonly>
            <p class="muted">WorkOS ID: <code>{{ $user->workos_id ?? 'not linked' }}</code></p>
            <div class="row" style="margin-top: 12px;">
                <button type="submit" class="button">Save</button>
            </div>
        </form>
        <p class="muted">Plan: <strong>{{ ucfirst($user->plan) }}</strong> ·
            <a href="{{ route('billing') }}">Billing</a></p>
    </div>

    <div class="card">
        <h2>Saved bruises</h2>
        @if ($bruises->isEmpty())
            <p class="muted">Nothing saved yet.</p>
        @else
            <ul>
                @foreach ($bruises as $bruise)
                    <li><a href="{{ route('bruise.show', $bruise) }}">{{ $bruise->input_text }}</a></li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2>Data</h2>
        <div class="row">
            <a class="button secondary" href="{{ route('settings.export') }}">Export account (JSON)</a>
            <form method="POST" action="{{ route('settings.delete') }}"
                  onsubmit="return confirm('Delete this account and all its saved data?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="button danger">Delete account</button>
            </form>
        </div>
        <p class="muted">Export reads bruises, paths, experiments, sprints and reviews from the shared
            database tables for this app.</p>
    </div>
@endsection
