<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('theme.name') }} @hasSection('title') — @yield('title') @endif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}">
            <img src="{{ config('theme.logo') }}" alt="{{ config('theme.name') }} logo">
            {{ config('theme.name') }}
        </a>
        <nav>
            @auth
                <a href="{{ route('dashboard.index') }}">Dashboard</a>
                <a href="{{ route('issues.index') }}">Issues</a>
                <a href="{{ route('triage.index') }}">Triage</a>
                <a href="{{ route('patches.index') }}">Patch log</a>
                <a href="{{ route('status.index') }}">Status</a>
                <a href="{{ route('metrics.index') }}">Metrics</a>
                <a href="{{ route('review.index') }}">Review</a>
                <a href="{{ route('settings.index') }}">Settings</a>
                <a href="{{ route('billing.index') }}">Billing</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="button secondary">Sign out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Sign in</a>
            @endauth
        </nav>
    </div>
</header>

<main>
    @if (isset($workspace) && isset($workspaces))
        <div class="row" style="margin-bottom: 14px;">
            <form method="GET" class="row">
                <label for="workspace" style="margin:0;">Workspace</label>
                <select id="workspace" name="workspace">
                    @foreach ($workspaces as $option)
                        <option value="{{ $option->id }}" @if ($option->id === $workspace->id) selected @endif>
                            {{ $option->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="button secondary">Switch</button>
            </form>
            <span class="pill rust">{{ $plan }} plan</span>
        </div>
    @endif

    @if (session('status'))
        <div class="flash status">{{ session('status') }}</div>
    @endif
    @if (session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="flash error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>

<footer>
    {{ config('theme.name') }} — {{ config('theme.tagline') }}
</footer>
</body>
</html>
