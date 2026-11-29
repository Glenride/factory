@extends('layouts.app')

@section('title', 'Metrics · Day-2 Ops')

@section('content')
    <h1>Metrics</h1>
    <p class="muted">{{ $workspace->name }} · {{ $metrics->count }} row(s) stored · plan: {{ $plan }}</p>

    <div class="card">
        <h2>Import a CSV export</h2>
        <p class="muted">Paste an export from Postgres, Plausible or your own dashboard. Columns: date, active_users, retention, conversion, churn. Rows that do not parse are skipped and reported.</p>
        <form method="post" action="{{ route('metrics.import') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <div class="row">
                <label for="csv">CSV text</label>
                <textarea id="csv" name="csv" rows="6" placeholder="date,active_users,retention,conversion,churn&#10;2026-11-01,1840,62,3.4,1.9"></textarea>
            </div>
            <button type="submit" class="button">Import rows</button>
        </form>
    </div>

    <div class="card">
        <h2>Add a row by hand</h2>
        <form method="post" action="{{ route('metrics.store') }}">
            @csrf
            <input type="hidden" name="workspace" value="{{ $workspace->id }}">
            <div class="row">
                <label for="date">Date</label>
                <input id="date" name="date" type="date" value="{{ now()->toDateString() }}" required>
                <label for="active_users">Active users</label>
                <input id="active_users" name="active_users" type="number" min="0" required>
                <label for="retention">Retention %</label>
                <input id="retention" name="retention" type="number" min="0" max="100" step="0.1">
                <label for="conversion">Conversion %</label>
                <input id="conversion" name="conversion" type="number" min="0" max="100" step="0.1">
                <label for="churn">Churn %</label>
                <input id="churn" name="churn" type="number" min="0" max="100" step="0.1">
            </div>
            <button type="submit" class="button">Add metric row</button>
        </form>
    </div>

    @if ($metrics->isEmpty())
        <div class="card">
            <p class="muted">No metric rows yet. Import a CSV or add one above.</p>
        </div>
    @else
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th class="num">Active users</th>
                        <th class="num">Retention</th>
                        <th class="num">Conversion</th>
                        <th class="num">Churn</th>
                        <th>Source</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($metrics as $metric)
                        <tr>
                            <td>{{ $metric->date instanceof \DateTime ? $metric->date->toDateString() : $metric->date }}</td>
                            <td class="num">{{ $metric->active_users }}</td>
                            <td class="num">{{ $metric->retention === null ? '—' : $metric->retention.'%' }}</td>
                            <td class="num">{{ $metric->conversion === null ? '—' : $metric->conversion.'%' }}</td>
                            <td class="num">{{ $metric->churn === null ? '—' : $metric->churn.'%' }}</td>
                            <td>{{ $metric->source }}</td>
                            <td>
                                <form method="post" action="{{ route('metrics.destroy', ['metric' => $metric->id, 'workspace' => $workspace->id]) }}">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="button danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="muted">Free plan stores {{ $limits['metrics'] }} rows. {{ $metrics->count }} stored.</p>
        </div>
    @endif
@endsection
