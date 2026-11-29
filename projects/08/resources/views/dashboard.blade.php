@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <h2>{{ $user->name }}</h2>
        <p class="muted">{{ $user->email }} · plan <strong>{{ ucfirst($user->plan) }}</strong> ·
            member since {{ $user->created_at->toDateString() }}</p>
        <div class="row" style="margin-top: 12px;">
            <a class="button" href="{{ route('home') }}">New bruise</a>
            <a class="button secondary" href="{{ route('billing') }}">Billing</a>
            <a class="button secondary" href="{{ route('settings') }}">Settings</a>
        </div>
    </div>

    <div class="card">
        <h2>Saved bruises</h2>
        @if ($bruises->isEmpty())
            <p class="muted">No bruises saved yet. Run one from the landing page.</p>
        @else
            <ul>
                @foreach ($bruises as $bruise)
                    <li>
                        <a href="{{ route('bruise.show', $bruise) }}">{{ $bruise->input_text }}</a>
                        <span class="muted">
                            ({{ $bruise->paths->first()?->move_text ?? 'no path recorded' }})
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="card">
        <h2>Sprint status</h2>
        @if ($sprint)
            <p>
                <strong>{{ $sprint->chosen_path }}</strong> —
                {{ $sprint->status === 'submitted' ? 'submitted for review' : 'draft' }}
                @if ($sprint->due_date)
                    · due {{ $sprint->due_date->toDateString() }}
                @endif
            </p>
            <div class="row" style="margin-top: 12px;">
                <a class="button" href="{{ route('sprint.show', $sprint) }}">Open worksheet</a>
                <a class="button secondary" href="{{ route('sprint.pdf', $sprint) }}">Download PDF</a>
            </div>
        @else
            <p class="muted">No sprint started. The sprint worksheet is unlocked by the Sprint plan.</p>
            <p><a href="{{ route('billing') }}">See plans</a></p>
        @endif
    </div>

    <div class="card">
        <h2>Review status</h2>
        @if ($review)
            <p>
                {{ $review->status === 'confirmed' ? 'Review booked and paid' : 'Review booking pending payment' }}
                @if ($review->slot)
                    · slot {{ $review->slot->slot_at->toDateString() }}
                @endif
            </p>
            <p><a href="{{ route('reviews.index') }}">Review bookings</a></p>
        @else
            <p class="muted">No review booked.</p>
            <p><a href="{{ route('reviews.index') }}">Book a pilot review slot</a></p>
        @endif
    </div>
@endsection
