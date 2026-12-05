@extends('layouts.plain')

@section('title', $page->title)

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
