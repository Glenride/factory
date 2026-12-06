@extends('layouts.plain')

@section('title', $page->title)

@section('meta')
    <meta name="description" content="{{ $page->metaDescription() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('theme.name') }}">
    <meta property="og:title" content="{{ $page->title }}">
    <meta property="og:description" content="{{ $page->metaDescription() }}">
    <meta property="og:url" content="{{ rtrim(config('app.url'), '/') }}{{ route('page.public', $page->slug, false) }}">
    <meta property="og:image" content="{{ rtrim(config('app.url'), '/') }}{{ route('page.share-card', $page->slug, false) }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $page->title }}">
    <meta name="twitter:description" content="{{ $page->metaDescription() }}">
    <meta name="twitter:image" content="{{ rtrim(config('app.url'), '/') }}{{ route('page.share-card', $page->slug, false) }}">
@endsection

@section('content')
    @include('partials.plain-page-fields', ['page' => $page])

    <div class="doc-actions">
        <form method="POST" action="{{ route('page.contact', $page->slug) }}">
            @csrf
            <button type="submit" class="button">Contact</button>
        </form>
        <button type="button" class="button secondary"
                onclick="navigator.clipboard.writeText('{{ route('page.public', $page->slug) }}')">Copy link</button>
    </div>
    <p class="doc-meta">{{ $views }} views · {{ $clicks }} contact clicks</p>

    <form class="doc-message" method="POST" action="{{ route('page.message', $page->slug) }}">
        @csrf
        <h2 class="doc-message-head">Send a message</h2>
        @if (session('status'))
            <p class="doc-meta">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <p class="doc-meta">{{ $errors->first() }}</p>
        @endif
        <label for="name">Your name</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        <label for="email">Your email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
        <button type="submit" class="button" style="margin-top: 14px;">Send</button>
    </form>
@endsection
