@extends('layouts.app')

@section('title', 'Settings · Day-2 Ops')

@section('content')
    <h1>Settings</h1>
    <p class="muted">{{ $user->email }} · plan <span class="pill rust">{{ $plan }}</span> · database schema <span class="pill plain">{{ config('factory.schema') }}</span></p>

    <div class="card">
        <h2>Plan limits</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Limit</th>
                    <th class="num">Allowed</th>
                    <th class="num">Used</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Issues</td>
                    <td class="num">{{ $limits['issues'] === PHP_INT_MAX ? 'unlimited' : $limits['issues'] }}</td>
                    <td class="num">{{ $issuesCount }}</td>
                </tr>
                <tr>
                    <td>Metric rows</td>
                    <td class="num">{{ $limits['metrics'] === PHP_INT_MAX ? 'unlimited' : $limits['metrics'] }}</td>
                    <td class="num">{{ $metricsCount }}</td>
                </tr>
                <tr>
                    <td>Status / patch history</td>
                    <td class="num">{{ $limits['history'] === PHP_INT_MAX ? 'unlimited' : $limits['history'] }}</td>
                    <td class="num">{{ $historyCount }}</td>
                </tr>
                <tr>
                    <td>Workspaces</td>
                    <td class="num">{{ $limits['workspaces'] === PHP_INT_MAX ? 'unlimited' : $limits['workspaces'] }}</td>
                    <td class="num">{{ $workspaces->count() }}</td>
                </tr>
                <tr>
                    <td>CSV export</td>
                    <td class="num">{{ $limits['export'] ? 'yes' : 'no' }}</td>
                    <td class="num">—</td>
                </tr>
                <tr>
                    <td>Ops Review</td>
                    <td class="num">{{ $limits['review'] ? 'yes' : 'no' }}</td>
                    <td class="num">—</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Workspaces</h2>
        <p class="muted">One workspace per shipped app: a store, a client portal, a side project.</p>
        @foreach ($workspaces as $option)
            <div class="row">
                <form method="post" action="{{ route('settings.workspace.rename', ['workspace' => $option->id]) }}" class="inline">
                    @csrf
                    @method('put')
                    <input type="hidden" name="workspace" value="{{ $option->id }}">
                    <input name="name" value="{{ $option->name }}" maxlength="120">
                    <button type="submit" class="button">Rename</button>
                </form>
                <form method="post" action="{{ route('settings.workspace.delete', ['workspace' => $option->id]) }}" class="inline">
                    @csrf
                    @method('delete')
                    <button type="submit" class="button danger">Delete</button>
                </form>
            </div>
        @endforeach
        <form method="post" action="{{ route('settings.workspace.create') }}">
            @csrf
            <div class="row">
                <label for="name">New workspace</label>
                <input id="name" name="name" required maxlength="120">
                <button type="submit" class="button">Create workspace</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h2>Export</h2>
        <p class="muted">Exports are produced from the {{ config('factory.schema') }} tables and are available on paid plans.</p>
        <div class="row">
            <a class="button" href="{{ route('settings.export.issues', ['workspace' => $workspace->id]) }}">issues.csv</a>
            <a class="button secondary" href="{{ route('settings.export.fix-list', ['workspace' => $workspace->id]) }}">fix-list.csv</a>
        </div>
    </div>
@endsection
