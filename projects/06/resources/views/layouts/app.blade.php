<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('theme.name') }} @hasSection('title') — @yield('title') @endif</title>
    <style>
        :root {
            --primary: {{ config('theme.colors.primary') }};
            --accent: {{ config('theme.colors.accent') }};
            --background: {{ config('theme.colors.background') }};
            --surface: {{ config('theme.colors.surface') }};
            --text: {{ config('theme.colors.text') }};
            --muted: {{ config('theme.colors.muted') }};
            --font-sans: {{ config('theme.fonts.sans') }};
            --font-display: {{ config('theme.fonts.display') }};
            --font-mono: {{ config('theme.fonts.mono') }};
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: var(--font-sans); background: var(--background); color: var(--text); line-height: 1.5; }
        a { color: var(--primary); }
        header { border-bottom: 1px solid #d8d3c8; background: var(--surface); }
        .header-inner { max-width: 900px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--text); font-family: var(--font-display); font-weight: 700; font-size: 18px; }
        .brand img { height: 32px; width: 32px; }
        nav { display: flex; align-items: center; gap: 12px; font-size: 14px; flex-wrap: wrap; margin-left: auto; }
        nav a { text-decoration: none; color: var(--text); }
        nav a:hover { color: var(--primary); }
        main { max-width: 900px; margin: 0 auto; padding: 24px 20px 48px; }
        footer { max-width: 900px; margin: 0 auto; padding: 0 20px 28px; color: var(--muted); font-size: 13px; }
        h1 { font-family: var(--font-display); font-size: 26px; margin: 0 0 6px; }
        h2 { font-family: var(--font-display); font-size: 18px; margin: 0 0 8px; }
        .card { background: var(--surface); border: 1px solid #d8d3c8; border-radius: 10px; padding: 16px 18px; margin-bottom: 16px; }
        .card p { margin: 6px 0; }
        .muted { color: var(--muted); font-size: 14px; }
        .pill { display: inline-block; background: var(--accent); color: #111827; border-radius: 6px; padding: 3px 8px; font-size: 12px; font-family: var(--font-mono); }
        .pill.rust { background: var(--primary); color: #fff; }
        .pill.plain { background: #e5e7eb; color: var(--text); }
        .button { display: inline-block; background: var(--primary); color: #fff; border: 0; border-radius: 8px; padding: 9px 14px; font-size: 14px; cursor: pointer; text-decoration: none; }
        .button.secondary { background: var(--surface); color: var(--text); border: 1px solid #c9c3b6; }
        .button.danger { background: #b91c1c; }
        .button:disabled { opacity: .55; cursor: not-allowed; }
        .flash { border-radius: 8px; padding: 10px 14px; margin-bottom: 16px; font-size: 14px; }
        .flash.status { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .flash.error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 10px 0 4px; }
        input[type=text], input[type=email], input[type=date], select, textarea { width: 100%; max-width: 460px; font: inherit; font-size: 14px; border: 1px solid #c9c3b6; border-radius: 8px; padding: 8px 10px; background: #fff; }
        textarea { min-height: 90px; font-family: var(--font-mono); }
        input[readonly] { background: var(--surface); color: var(--muted); }
        .row { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
        form.inline { display: inline; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #e3ded4; }
        th { font-family: var(--font-mono); font-size: 12px; text-transform: uppercase; color: var(--muted); }
        td.num { font-family: var(--font-mono); }
        .stats { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 16px; }
        .stat { background: var(--surface); border: 1px solid #d8d3c8; border-radius: 10px; padding: 10px 14px; font-size: 13px; }
        .stat strong { display: block; font-family: var(--font-mono); font-size: 18px; }
    </style>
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
