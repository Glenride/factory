<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('theme.name') }} @hasSection('title') — @yield('title') @endif</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Inconsolata:wght@400;700&family=Manrope:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/plainpage.css">
</head>
<body>
<header class="site-nav">
    <div class="nav-inner">
        <a class="wordmark" href="{{ route('home') }}">
            <img src="{{ config('theme.logo') }}" alt="" aria-hidden="true">
            {{ config('theme.name') }}
        </a>
        <nav class="nav-links" aria-label="Main">
            <a href="{{ route('plain-check') }}">Plain check</a>
            <a class="nav-optional" href="{{ route('home') }}#how-it-works">How it works</a>
            <a class="nav-optional" href="{{ route('pricing') }}">Pricing</a>
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="button quiet">Sign out</button>
                </form>
            @else
                <a class="nav-signin" href="{{ route('login') }}">Sign in</a>
            @endauth
        </nav>
    </div>
</header>

<main class="wrap">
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

<footer class="site-footer">
    <div class="footer-inner">
        <span class="tag">{{ config('theme.name') }} — {{ config('theme.tagline') }}</span>
        <a href="{{ route('plain-check') }}">Plain check</a>
        <a href="{{ route('pricing') }}">Pricing</a>
        <a href="{{ route('rules') }}">Rules</a>
    </div>
</footer>
</body>
</html>
