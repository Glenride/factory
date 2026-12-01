@extends('layouts.app')

@section('title', 'Day-2 operations')

@section('content')
    <h1>{{ config('theme.name') }}</h1>
    <p class="muted">{{ config('theme.tagline') }}</p>

    <div class="card">
        <h2>The loop</h2>
        <ol>
            <li><strong>Capture</strong> — enter issues, errors, feedback, status, and CSV metrics.</li>
            <li><strong>Triage</strong> — keyword rules classify the issue and the score
                (severity × 3 + impact × 2 − effort) ranks the queue.</li>
            <li><strong>Ship</strong> — assign an owner, resolve, and log a patch note.</li>
        </ol>
        <p class="muted">Everything is stored in your workspace. No live telemetry — manual capture, CSV import, and stored status only.</p>
        <div class="row" style="margin-top: 12px;">
            <a class="button" href="{{ route('login') }}">Sign in with Albert Pass</a>
        </div>
    </div>

    <div class="card">
        <h2>Plans</h2>
        <table>
            <thead>
                <tr><th>Plan</th><th>Price</th><th>What you get</th></tr>
            </thead>
            <tbody>
                @foreach (config('day2.plans') as $key => $plan)
                    <tr>
                        <td>{{ $plan['label'] }}</td>
                        <td class="num">{{ $plan['price_display'] }}</td>
                        <td>
                            @php $cap = fn (int $limit): string => $limit >= 1000 ? 'unlimited' : (string) $limit; @endphp
                            {{ $cap($plan['limits']['issues']) }} issues,
                            {{ $cap($plan['limits']['metrics']) }} metric rows,
                            {{ $cap($plan['limits']['history']) }} history entries
                            @if ($plan['limits']['export']), CSV export @endif
                            @if ($plan['limits']['review']), ops review @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
