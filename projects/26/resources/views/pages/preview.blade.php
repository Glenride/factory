@extends('layouts.app')

@section('title', 'Preview')

@section('content')
    <section class="page-head">
        <h1>Preview</h1>
        <p class="page-sub">{{ $page->title }} @if ($page->isPublished()) · /p/{{ $page->slug }} @else · draft @endif</p>
        <div class="cta-row" style="margin-top: 20px;">
            <a class="button secondary" href="{{ route('pages.edit', $page->id) }}">Back to editor</a>
            <form class="inline" method="POST" action="{{ route('pages.copy-review', $page->id) }}">
                @csrf
                <button type="submit" class="button secondary">Copy review</button>
            </form>
            @if (! $page->isPublished())
                <form class="inline" method="POST" action="{{ route('pages.publish', $page->id) }}">
                    @csrf
                    <button type="submit" class="button">Publish</button>
                </form>
            @endif
            <a class="button secondary" href="{{ route('pages.export', $page->id) }}">Export HTML</a>
            @if ($page->isPublished())
                <a class="button" href="{{ route('page.public', $page->slug) }}">Open published page</a>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="preview-frame">
            <div class="preview-bar" aria-hidden="true">
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-url">{{ $page->isPublished() ? '/p/'.$page->slug : 'Draft preview' }}</span>
            </div>
            <div class="doc">
                @include('partials.plain-page-fields', ['page' => $page])
            </div>
        </div>
    </section>

    @if ($flags->count() > 0)
        <section class="section">
            <div class="section-head">
                <h2>Copy review</h2>
            </div>
            <ul class="list">
                @foreach ($flags as $flag)
                    <li>
                        <span class="flag">{{ $flag->field_name }}: "{{ $flag->banned_word }}"</span>
                        <form class="inline" method="POST" action="{{ route('pages.replace', $page->id) }}">
                            @csrf
                            <input type="hidden" name="field" value="{{ $flag->field_name }}">
                            <input type="hidden" name="word" value="{{ $flag->banned_word }}">
                            <button type="submit" class="button quiet">Replace with "{{ $flag->suggested_word }}"</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
