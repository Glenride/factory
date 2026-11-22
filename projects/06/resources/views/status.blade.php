@extends('layouts.app')

@section('title', 'Status · Day-2 Ops')

@section('content')
    <h1>Status</h1>
    <p class="muted">{{ $workspace->name }} · current status: <span class="pill {{ $workspace->status === 'up' ? 'pill rust' : 'pill slate' }}">{{ $workspace->status }}</span></p>

    <div class="card">
        <h2>Record today's status</h2>
        <form method="post" action="{{ route('status.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <div class="row">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @foreach (['up', 'degraded', 'down'] as $option)
                        <option value="{{ $option }}" @selected($workspace->status === $option)>{{ ucfirst($option) }}</option>
                    @endforeach
                </select>
                <label for="last_deploy_date">Last deploy</label>
                <input id="last_deploy_date" name="last_deploy_date" type="date" value="{{ $workspace->last_deploy_date ? $workspace->last_deploy_date->toDateString() : now()->toDateString() }}">
                <label for="error_count">Errors seen</label>
                <input id="error_count" name="error_count" type="number" min="0" value="{{ $workspace->error_count }}">
            </div>
            <button type="submit" class="button">Save status</button>
        </form>
    </div>

    <div class="card">
        <h2>Status history</h2>
        @if ($events->isEmpty())
            <p class="muted">No history recorded yet.</p>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Recorded</th>
                        <th>Status</th>
                        <th>Last deploy</th>
                        <th class="num">Errors</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->created_at->toDateTimeString() }}</td>
                            <td>{{ $event->status }}</td>
                            <td>{{ $event->last_deploy_date ? $event->last_deploy_date->toDateString() : '—' }}</td>
                            <td class="num">{{ $event->error_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="muted">Free plan keeps {{ $limits['history'] }} history entries. {{ $events->count }} recorded.</p>
        @endif
    </div>
@endsection
