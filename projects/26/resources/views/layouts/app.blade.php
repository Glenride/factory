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
            --accent-wash: #f3ddd2;
            --background: {{ config('theme.colors.background') }};
            --surface: {{ config('theme.colors.surface') }};
            --text: {{ config('theme.colors.text') }};
            --muted: {{ config('theme.colors.muted') }};
            --rule: #e0d6c2;
            --font-sans: {{ config('theme.fonts.sans') }};
            --font-display: {{ config('theme.fonts.display') }};
            --font-mono: {{ config('theme.fonts.mono') }};
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; font-family: var(--font-sans); background: var(--background); color: var(--text); font-size: 17px; line-height: 1.6; }
        h1, h2, h3 { font-family: var(--font-display); font-weight: 700; line-height: 1.15; margin: 0 0 10px; }
        h1 { font-size: clamp(34px, 6vw, 54px); letter-spacing: -0.01em; }
        h2 { font-size: clamp(24px, 3.4vw, 32px); }
        h3 { font-size: 19px; }
        p { margin: 0 0 14px; }
        a { color: var(--text); }
        ::selection { background: var(--accent-wash); }

        /* Header */
        header { border-bottom: 1px solid var(--rule); background: var(--background); }
        .header-inner { max-width: 920px; margin: 0 auto; padding: 16px 20px; display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; color: var(--text); font-family: var(--font-display); font-weight: 700; font-size: 20px; margin-right: auto; }
        .brand img { height: 30px; width: 30px; }
        nav { display: flex; align-items: center; gap: 18px; font-size: 15px; flex-wrap: wrap; }
        nav a { text-decoration: none; color: var(--muted); }
        nav a:hover { color: var(--text); text-decoration: underline; text-underline-offset: 3px; }
        nav .button { font-size: 14px; padding: 7px 13px; }

        main { max-width: 920px; margin: 0 auto; padding: 0 20px 64px; }
        footer { border-top: 1px solid var(--rule); }
        .footer-inner { max-width: 920px; margin: 0 auto; padding: 22px 20px 30px; color: var(--muted); font-size: 14px; display: flex; gap: 14px; flex-wrap: wrap; align-items: baseline; }
        .footer-inner .tag { margin-right: auto; }
        .footer-inner a { color: var(--muted); text-decoration: none; }
        .footer-inner a:hover { color: var(--text); text-decoration: underline; text-underline-offset: 3px; }

        /* Sections */
        .section { padding: 56px 0 8px; }
        .section + .section { border-top: 1px solid var(--rule); margin-top: 48px; }
        .eyebrow { font-family: var(--font-mono); font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; color: var(--accent); margin: 0 0 12px; }
        .lede { font-size: 19px; line-height: 1.55; max-width: 640px; }
        .muted { color: var(--muted); font-size: 15px; }
        .small { font-size: 14px; }

        /* Hero */
        .hero { padding: 64px 0 8px; }
        .hero h1 { max-width: 760px; }
        .hero .sub { font-size: 20px; line-height: 1.5; max-width: 620px; margin-bottom: 12px; }
        .hero .promise { font-family: var(--font-mono); font-size: 14px; color: var(--muted); margin-bottom: 28px; }

        /* Buttons */
        .button { display: inline-block; background: var(--primary); color: var(--background); border: 1px solid var(--primary); padding: 12px 20px; font-size: 16px; font-weight: 600; cursor: pointer; text-decoration: none; border-radius: 2px; }
        .button:hover { background: var(--accent); border-color: var(--accent); }
        .button.secondary { background: transparent; color: var(--text); border: 1px solid var(--text); }
        .button.secondary:hover { background: var(--text); color: var(--background); }
        .button.danger { background: var(--accent); color: #fff; border: 1px solid var(--accent); }
        .button:disabled { opacity: .55; cursor: not-allowed; }
        .row { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; margin-top: 16px; }

        /* Cards (kept for signed-in pages) */
        .card { background: var(--surface); border: 1px solid var(--rule); padding: 22px; margin-bottom: 16px; }
        .card h2 { font-size: 22px; }
        .card p { margin: 6px 0; }
        .flash { border: 1px solid var(--rule); background: var(--surface); padding: 12px 16px; margin: 20px 0 16px; font-size: 15px; }
        .flash.status { border-color: #b7c4b2; }
        .flash.error { border-color: var(--accent); color: var(--accent); }
        label { display: block; font-size: 14px; font-weight: 600; margin: 14px 0 5px; }
        input[type=text], input[type=email], textarea { width: 100%; max-width: 640px; font: inherit; font-size: 16px; border: 1px solid var(--rule); background: var(--surface); padding: 11px 13px; border-radius: 2px; }
        input:focus, textarea:focus { outline: 2px solid var(--accent); outline-offset: 1px; }
        input[readonly] { background: var(--background); color: var(--muted); }
        form.inline { display: inline; }
        .list { margin: 0; padding: 0; }
        .list li { list-style: none; border-bottom: 1px solid var(--rule); padding: 9px 0; font-size: 15px; }
        .plain-page h1 { font-size: 26px; }
        .plain-page p { margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 15px; }
        th, td { text-align: left; border-bottom: 1px solid var(--rule); padding: 10px 8px; }
        .flag { color: var(--accent); font-size: 14px; font-weight: 600; }
        mark { background: var(--accent-wash); color: inherit; padding: 0 2px; border-bottom: 2px solid var(--accent); }

        /* Before / after */
        .ba-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px; }
        .ba-panel { background: var(--surface); border: 1px solid var(--rule); padding: 20px; }
        .ba-panel.after { border-color: var(--text); border-width: 2px; }
        .ba-label { font-family: var(--font-mono); font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; margin: 0 0 12px; }
        .ba-label.bad { color: var(--accent); }
        .ba-panel h3 { font-size: 21px; }
        .ba-panel p { font-size: 15px; margin-bottom: 8px; }

        /* Steps */
        .steps { list-style: none; margin: 24px 0 0; padding: 0; counter-reset: step; }
        .steps li { counter-increment: step; display: flex; gap: 18px; padding: 18px 0; border-bottom: 1px solid var(--rule); align-items: baseline; }
        .steps li::before { content: counter(step); font-family: var(--font-display); font-size: 30px; font-weight: 700; color: var(--accent); line-height: 1; min-width: 34px; }
        .steps p { margin: 0; font-size: 17px; }

        /* What you get */
        .get-list { list-style: none; margin: 20px 0 0; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .get-list li { background: var(--surface); border: 1px solid var(--rule); padding: 18px; }
        .get-list strong { display: block; font-family: var(--font-display); font-size: 18px; margin-bottom: 4px; }
        .get-list span { font-size: 15px; color: var(--muted); }

        /* Pricing */
        .price-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 24px; }
        .price-card { background: var(--surface); border: 1px solid var(--rule); padding: 26px; display: flex; flex-direction: column; }
        .price-card.featured { border: 2px solid var(--text); }
        .price-name { font-family: var(--font-mono); font-size: 12px; letter-spacing: 0.14em; text-transform: uppercase; margin: 0 0 8px; }
        .price-amount { font-family: var(--font-display); font-size: 42px; font-weight: 700; line-height: 1; margin: 0 0 4px; }
        .price-note { color: var(--muted); font-size: 14px; margin-bottom: 16px; }
        .price-card ul { margin: 0 0 20px; padding-left: 18px; font-size: 15px; }
        .price-card li { margin-bottom: 6px; }
        .price-card .button { margin-top: auto; text-align: center; }

        /* Plain check */
        .score-block { text-align: left; padding: 8px 0 4px; }
        .score-number { font-family: var(--font-display); font-size: clamp(72px, 16vw, 120px); font-weight: 700; line-height: 0.95; color: var(--accent); }
        .score-line { font-size: 22px; font-family: var(--font-display); font-weight: 700; margin: 6px 0 4px; }
        .check-text { background: var(--surface); border: 1px solid var(--rule); padding: 20px; font-size: 17px; line-height: 1.7; overflow-wrap: anywhere; white-space: normal; }
        .replace-list { margin: 16px 0 0; padding: 0; }
        .replace-list li { list-style: none; display: flex; gap: 10px; flex-wrap: wrap; align-items: baseline; border-bottom: 1px solid var(--rule); padding: 10px 0; font-size: 16px; }
        .replace-list .word { font-weight: 700; }
        .replace-list .count { font-family: var(--font-mono); font-size: 13px; color: var(--muted); }
        .replace-list .say { color: var(--accent); font-weight: 600; }

        .final-cta { text-align: left; padding: 56px 0 8px; }
        .final-cta h2 { font-size: clamp(26px, 4vw, 36px); max-width: 640px; }

        @media (max-width: 680px) {
            body { font-size: 16px; }
            .hero { padding-top: 40px; }
            .section { padding-top: 40px; }
            .ba-grid, .price-grid, .get-list { grid-template-columns: 1fr; }
            .header-inner { gap: 10px; }
            nav { gap: 14px; font-size: 14px; }
            .button { width: 100%; text-align: center; }
            .row .button { width: auto; }
            nav .button { width: auto; }
            .steps li::before { font-size: 24px; min-width: 26px; }
        }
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
            <a href="{{ route('plain-check') }}">Plain check</a>
            <a href="{{ route('home') }}#how-it-works">How it works</a>
            <a href="{{ route('pricing') }}">Pricing</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('settings') }}">Settings</a>
                <a href="{{ route('billing') }}">Billing</a>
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
    <div class="footer-inner">
        <span class="tag">{{ config('theme.name') }} — {{ config('theme.tagline') }}</span>
        <a href="{{ route('plain-check') }}">Plain check</a>
        <a href="{{ route('home') }}#how-it-works">How it works</a>
        <a href="{{ route('pricing') }}">Pricing</a>
        <a href="{{ route('rules') }}">Rules</a>
    </div>
</footer>
</body>
</html>
