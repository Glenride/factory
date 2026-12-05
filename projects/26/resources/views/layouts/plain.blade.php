<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('theme.name'))</title>
    @yield('meta')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Inconsolata:wght@400&family=Manrope:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/plainpage.css">
</head>
<body class="doc-body">
    <main class="doc">
        @yield('content')
    </main>
</body>
</html>
