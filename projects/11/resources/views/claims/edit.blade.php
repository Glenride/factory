@extends('layouts.app')

@section('title', 'Edit claim')

@section('content')
    <div class="card">
        <h2>Edit claim</h2>

        <form method="POST" action="{{ route('claims.update', $claim) }}">
            @csrf
            @method('PUT')

            <label for="league">League</label>
            <select id="league" name="league" required>
                @foreach ($leagues as $league)
                    <option value="{{ $league->slug }}" {{ $claim->league->slug === $league->slug ? 'selected' : '' }}>
                        {{ $league->name }} ({{ $league->status }})
                    </option>
                @endforeach
            </select>

            <label for="claim_text">Claim</label>
            <textarea id="claim_text" name="claim_text" required>{{ old('claim_text', $claim->claim_text) }}</textarea>

            <label for="stake_points">Stake (simulated points)</label>
            <input type="number" id="stake_points" name="stake_points" min="0" max="10000"
                   value="{{ old('stake_points', $claim->stake_points) }}" required>

            <label for="deadline">Deadline</label>
            <input type="date" id="deadline" name="deadline"
                   value="{{ old('deadline', $claim->deadline?->toDateString()) }}" required>

            <label for="verification_method">Verification method</label>
            <input type="text" id="verification_method" name="verification_method"
                   value="{{ old('verification_method', $claim->verification_method) }}" required>

            <label for="evidence_note">Evidence note (optional)</label>
            <input type="text" id="evidence_note" name="evidence_note"
                   value="{{ old('evidence_note', $claim->evidence_note) }}">

            <div class="row" style="margin-top: 16px;">
                <button type="submit" class="button">Save changes</button>
                <a class="button secondary" href="{{ route('claims.show', $claim) }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
