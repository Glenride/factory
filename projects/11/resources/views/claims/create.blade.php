@extends('layouts.app')

@section('title', 'New claim')

@section('content')
    <div class="card">
        <h2>Post a claim</h2>
        <p class="muted">A claim needs a stake, a deadline, and a way to verify it. Unresolved after the deadline scores as Unresolved.</p>

        <form method="POST" action="{{ route('claims.store') }}">
            @csrf

            <label for="league">League</label>
            <select id="league" name="league" required>
                @foreach ($leagues as $league)
                    <option value="{{ $league->slug }}" {{ $selected === $league->slug ? 'selected' : '' }}>
                        {{ $league->name }} ({{ $league->status }})
                    </option>
                @endforeach
            </select>

            <label for="claim_text">Claim</label>
            <textarea id="claim_text" name="claim_text" required>{{ old('claim_text') }}</textarea>

            <label for="stake_points">Stake (simulated points)</label>
            <input type="number" id="stake_points" name="stake_points" min="0" max="10000" value="{{ old('stake_points', 25) }}" required>

            <label for="deadline">Deadline</label>
            <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}" required>

            <label for="verification_method">Verification method</label>
            <input type="text" id="verification_method" name="verification_method"
                   value="{{ old('verification_method') }}"
                   placeholder="Metric, public artifact, or third-party check" required>

            <label for="evidence_note">Evidence note (optional)</label>
            <input type="text" id="evidence_note" name="evidence_note" value="{{ old('evidence_note') }}">

            <div class="row" style="margin-top: 16px;">
                <button type="submit" class="button">Save claim</button>
                <a class="button secondary" href="{{ route('dashboard') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
