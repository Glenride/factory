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
@endsection
