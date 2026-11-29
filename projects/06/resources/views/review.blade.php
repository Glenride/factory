@extends('layouts.app')

@section('title', 'Ops Review · Day-2 Ops')

@section('content')
    <h1>Ops Review</h1>
    <p class="muted">{{ $workspace->name }} · {{ $requests->count }} review request(s)</p>

    <div class="card">
        <h2>What the review covers</h2>
        <p>Two hours with an operations engineer on your queue, metrics and status history: a patch you can ship, a 90-day maintenance plan, and the prioritized fix list exported from your own data.</p>
        <div class="stats">
            <div class="stat"><strong>{{ $workspace->issues()->where('status', '!=', 'resolved')->count() }}</strong> open issues</div>
            <div class="stat"><strong>{{ $workspace->metrics()->count() }}</strong> metric rows</div>
            <div class="stat"><strong>{{ $workspace->historyCount() }}</strong> history entries</div>
        </div>
    </div>

    @if ($limits['review'])
        <div class="card">
            <form method="post" action="{{ route('review.store') }}">
                @csrf
                <input type="hidden" name="workspace" value="{{ $workspace->id }}">
                <button type="submit" class="button">Request an Ops Review</button>
            </form>
        </div>

        @if ($requests->isEmpty())
            <div class="card">
                <p class="muted">No review requested yet for {{ $workspace->name }}.</p>
            </div>
        @else
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Requested</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                            <tr>
                                <td>{{ $request->created_at->toDateString() }}</td>
                                <td>{{ $request->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @else
        <div class="card">
            <p class="muted">The Ops Review plan is required to request a review. Current plan: {{ $plan }}.</p>
            <div class="row">
                <a class="button" href="{{ route('billing.index', ['workspace' => $workspace->id]) }}">See plans and pricing</a>
            </div>
        </div>
    @endif
@endsection
