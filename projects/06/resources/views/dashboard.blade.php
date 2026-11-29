@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>{{ $workspace->name }}</h1>
    <p class="muted">Status {{ $latestStatus ? $latestStatus->status : 'not recorded' }} ·
        {{ $issueCount }} issue(s) captured · {{ $metricCount }} metric row(s) · {{ $patchCount }} patch(es) shipped ·
        {{ $plan }} plan.</p>

    <div class="card">
        <h2>Add an issue</h2>
        <form method="POST" action="{{ route('issues.store', ['workspace' => $workspace->id]) }}">
            @csrf
            <label for="title">Issue</label>
            <input type="text" id="title" name="title" maxlength="255" required>

            <div class="row">
                <label for="severity" style="margin-right:8px;">Severity</label>
                <select id="severity" name="severity">
                    @foreach (App\Models\ScoringRule::labels('severity') as $label)
                        <option value="{{ $label }}">{{ $label }}</option>
                    @endforeach
                </select>

                <label for="impact" style="margin-right:8px;">Impact</label>
                <select id="impact" name="impact">
                    @foreach (App\Models\ScoringRule::labels('impact') as $label)
                        <option value="{{ $label }}">{{ $label }}</option>
                    @endforeach
                </select>

                <label for="effort" style="margin-right:8px;">Effort</label>
                <select id="effort" name="effort">
                    @foreach (App\Models\ScoringRule::labels('effort') as $label)
                        <option value="{{ $label }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <label for="notes">Notes</label>
            <input type="text" id="notes" name="notes" maxlength="2000">

            <div class="row" style="margin-top: 12px;">
                <button type="submit" class="button">Capture issue</button>
                <a class="button secondary" href="{{ route('issues.index', ['workspace' => $workspace->id]) }}">All issues</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Top 5 open issues</h2>
        @if ($openIssues->isEmpty())
            <p class="muted">Nothing in the queue. Capture an issue above.</p>
        @else
            <table>
                <thead>
                    <tr><th>Score</th><th>Issue</th><th>Type</th><th>Owner</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($openIssues as $issue)
                        <tr>
                            <td class="num">{{ $issue->score }}</td>
                            <td><a href="{{ route('issues.show', ['issue' => $issue->id, 'workspace' => $workspace->id]) }}">{{ $issue->title }}</a></td>
                            <td>{{ $issue->type }}</td>
                            <td>{{ $issue->owner_name ?? 'Unassigned' }}</td>
                            <td>{{ $issue->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="card">
        <h2>Record status</h2>
        <form method="POST" action="{{ route('status.store', ['workspace' => $workspace->id]) }}">
            @csrf
            <div class="row">
                <label for="status" style="margin:0;">Status</label>
                <select id="status" name="status">
                    @foreach (App\Models\StatusEvent::STATUSES as $value)
                        <option value="{{ $value }}" @if ($value === ($latestStatus->status ?? 'up')) selected @endif>{{ $value }}</option>
                    @endforeach
                </select>
                <label for="last_deploy_date" style="margin:0;">Last deploy</label>
                <input type="date" id="last_deploy_date" name="last_deploy_date" value="{{ $workspace->last_deploy_date ? $workspace->last_deploy_date->toDateString() : '' }}">
                <label for="error_count" style="margin:0;">Errors</label>
                <input type="text" id="error_count" name="error_count" value="{{ $workspace->error_count }}" style="max-width:120px;">
                <button type="submit" class="button">Save status</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Paste metrics CSV</h2>
        <p class="muted">Columns: date, active_users, retention, conversion, churn. No live data is fetched.</p>
        <form method="POST" action="{{ route('metrics.import', ['workspace' => $workspace->id]) }}">
            @csrf
            <label for="csv">CSV</label>
            <textarea id="csv" name="csv" placeholder="date,active_users,retention,conversion,churn&#10;2026-11-22,140,42,5,9"></textarea>
            <div class="row" style="margin-top: 10px;">
                <button type="submit" class="button">Import rows</button>
                <a class="button secondary" href="{{ route('metrics.index', ['workspace' => $workspace->id]) }}">Metrics table</a>
            </div>
        </form>
    </div>

    @if ($recentMetrics->isNotEmpty())
        <div class="card">
            <h2>Recent metrics</h2>
            <table>
                <thead>
                    <tr><th>Date</th><th>Active users</th><th>Retention</th><th>Conversion</th><th>Churn</th><th>Source</th></tr>
                </thead>
                <tbody>
                    @foreach ($recentMetrics as $metric)
                        <tr>
                            <td class="num">{{ $metric->date->toDateString() }}</td>
                            <td class="num">{{ $metric->active_users }}</td>
                            <td class="num">{{ $metric->retention }}</td>
                            <td class="num">{{ $metric->conversion }}</td>
                            <td class="num">{{ $metric->churn }}</td>
                            <td>{{ $metric->source }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
