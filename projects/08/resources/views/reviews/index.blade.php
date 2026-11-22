@extends('layouts.app')

@section('title', 'Review booking')

@section('content')
    <div class="card">
        <h2>Pilot review slots</h2>
        <p class="muted">A person reads your submitted sprint and gives you a written response.
            Booking is the Review plan ($126 one-time) through Stripe Checkout.</p>

        @if ($available)
            <form method="POST" action="{{ route('reviews.book') }}">
                @csrf
                <label for="slot_id">Slot</label>
                <select id="slot_id" name="slot_id" style="font: inherit; font-size: 14px; padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 8px;">
                    @foreach ($available as $slot)
                        <option value="{{ $slot->id }}">
                            {{ $slot->slot_at->toDateString() }} ({{ $slot->capacity }} seat{{ $slot->capacity > 1 ? 's' : '' }})
                        </option>
                    @endforeach
                </select>

                <label for="sprint_id">Which submitted sprint?</label>
                @if ($sprints->isEmpty())
                    <p class="muted">You have no submitted sprint yet. Open a worksheet, fill the
                        decision brief and submit it first.</p>
                @else
                    <select id="sprint_id" name="sprint_id" style="font: inherit; font-size: 14px; padding: 9px 11px; border: 1px solid #d1d5db; border-radius: 8px;">
                        @foreach ($sprints as $sprint)
                            <option value="{{ $sprint->id }}">{{ $sprint->chosen_path }}</option>
                        @endforeach
                    </select>
                    <div class="row" style="margin-top: 12px;">
                        <button type="submit" class="button">Book and pay</button>
                    </div>
                @endif
            </form>
        @else
            <p class="muted">All pilot slots are taken this round.</p>
        @endif

        <table style="width:100%; border-collapse: collapse; font-size: 14px; margin-top: 14px;">
            <thead>
                <tr>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Slot</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Capacity</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Availability</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($slots as $slot)
                    <tr>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $slot->slot_at->toDateString() }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $slot->capacity }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">
                            {{ $slot->isAvailable() ? 'open' : 'full' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Your review bookings</h2>
        @if ($reviews->isEmpty())
            <p class="muted">No bookings yet.</p>
        @else
            <ul>
                @foreach ($reviews as $review)
                    <li>
                        {{ $review->slot?->slot_at?->toDateString() ?? 'no slot' }}
                        — {{ $review->status === 'confirmed' ? 'paid and confirmed' : 'awaiting payment' }}
                        @if ($review->sprint)
                            · sprint: {{ $review->sprint->chosen_path }}
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
