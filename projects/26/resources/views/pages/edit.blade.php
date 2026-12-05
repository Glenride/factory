@extends('layouts.app')

@section('title', 'Edit page')

@section('content')
    <section class="page-head">
        <h1>{{ $page->title ?: 'Untitled page' }}</h1>
        <p class="page-sub">Status: {{ $page->status }} @if ($page->slug) · /p/{{ $page->slug }} @endif</p>
    </section>

    @if ($rewrite)
        <div class="panel" style="margin-top: 24px;">
            <div class="rewrite-head">
                <h2 style="font-size: 22px; margin: 0;">Rewrite</h2>
                <p class="muted small" style="margin: 0;">Nothing is saved until you apply.</p>
            </div>

            <div class="stat-row">
                <div class="stat">
                    <span class="stat-num">{{ $rewrite['beforeScore'] }}</span>
                    <span class="stat-label">Before — marketing words</span>
                </div>
                <div class="stat">
                    <span class="stat-num">{{ $rewrite['afterScore'] }}</span>
                    <span class="stat-label">After — marketing words</span>
                </div>
            </div>

            @if ($rewrite['note'])
                <p class="muted small">{{ $rewrite['note'] }}</p>
                <div class="rewrite-raw">{{ $rewrite['raw'] }}</div>
            @else
                <form method="POST" action="{{ route('pages.rewrite.apply', $page->id) }}">
                    @csrf
                    @foreach ($rewrite['fields'] as $field)
                        <div class="rewrite-row">
                            <input type="checkbox" name="accepted[]" value="{{ $field['name'] }}"
                                   id="accept-{{ $field['name'] }}"
                                   aria-label="Accept {{ $field['label'] }}"
                                   @checked($field['after'] !== $field['before'])>
                            <div>
                                <p class="rewrite-col-label">{{ $field['label'] }} — now</p>
                                <p class="rewrite-text">{{ $field['before'] !== '' ? $field['before'] : 'Empty' }}</p>
                            </div>
                            <div class="rewrite-after">
                                <p class="rewrite-col-label">Rewritten</p>
                                <p class="rewrite-text">{{ $field['after'] !== '' ? $field['after'] : 'Empty' }}</p>
                                <input type="hidden" name="values[{{ $field['name'] }}]" value="{{ $field['after'] }}">
                            </div>
                        </div>
                    @endforeach

                    <div class="editor-actions">
                        <button type="submit" class="button">Apply accepted</button>
                    </div>
                </form>
            @endif
        </div>
    @endif

    <div class="editor-grid" style="margin-top: 28px;">
        <div>
            <form method="POST" action="{{ route('pages.save', $page->id) }}">
                @csrf
                <div class="editor-fields">
                    <div class="editor-field">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="{{ old('title', $page->title) }}">
                    </div>
                    <div class="editor-field">
                        <label for="offer">Offer</label>
                        <input type="text" id="offer" name="offer" value="{{ old('offer', $page->offer) }}">
                    </div>
                    <div class="editor-field">
                        <label for="audience">Who it is for</label>
                        <input type="text" id="audience" name="audience" value="{{ old('audience', $page->audience) }}">
                    </div>
                    <div class="editor-field">
                        <label for="why">Why it matters</label>
                        <input type="text" id="why" name="why" value="{{ old('why', $page->why) }}">
                    </div>
                    <div class="editor-field">
                        <label for="proof">Proof</label>
                        <input type="text" id="proof" name="proof" value="{{ old('proof', $page->proof) }}">
                    </div>
                    <div class="editor-field">
                        <label for="cta">Call to action</label>
                        <input type="text" id="cta" name="cta" value="{{ old('cta', $page->cta) }}">
                    </div>
                    <div class="editor-field">
                        <label for="contact">Contact</label>
                        <input type="email" id="contact" name="contact" value="{{ old('contact', $page->contact) }}">
                    </div>
                    <div class="editor-field">
                        <label for="brief">Brief</label>
                        <textarea id="brief" name="brief" rows="4">{{ old('brief', $page->brief) }}</textarea>
                    </div>
                </div>

                <div class="editor-actions">
                    <button type="submit" class="button">Save draft</button>
                </div>
            </form>

            <div class="editor-actions">
                <a class="button secondary" href="{{ route('pages.preview', $page->id) }}">Preview</a>
                <form class="inline" method="POST" action="{{ route('pages.publish', $page->id) }}">
                    @csrf
                    <button type="submit" class="button">Publish</button>
                </form>
                <form class="inline" method="POST" action="{{ route('pages.copy-review', $page->id) }}">
                    @csrf
                    <button type="submit" class="button secondary">Copy review</button>
                </form>
                @if ($rewriteConfigured)
                    <form class="inline" method="POST" action="{{ route('pages.rewrite', $page->id) }}">
                        @csrf
                        <button type="submit" class="button secondary">Rewrite it plain</button>
                    </form>
                @else
                    <button type="button" class="button secondary" disabled>Rewrite it plain</button>
                    <p class="muted small" style="margin: 0; align-self: center;">Rewrite is not configured yet.</p>
                @endif
                <a class="button secondary" href="{{ route('pages.export', $page->id) }}">Export HTML</a>
                <form class="inline" method="POST" action="{{ route('pages.delete', $page->id) }}"
                      onsubmit="return confirm('Delete this page?');">
                    @csrf
                    <button type="submit" class="button danger">Delete</button>
                </form>
            </div>
        </div>

        <aside>
            @if ($flags && $flags->count() > 0)
                <div class="panel" style="margin-bottom: 18px;">
                    <h2 style="font-size: 22px;">Copy review</h2>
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
                </div>
            @else
                <div class="panel">
                    <h2 style="font-size: 22px;">Copy review</h2>
                    <p class="muted small" style="margin: 0;">No marketing words flagged. Run "Copy review" to check the fields.</p>
                </div>
            @endif

            <div class="panel" style="margin-top: 18px;">
                <h2 style="font-size: 22px;">Before you publish</h2>
                <p class="muted small">Title, offer, call to action, and contact are required. Everything else is optional.</p>
            </div>

            <div class="panel" style="margin-top: 18px;">
                <h2 style="font-size: 22px;">Words</h2>
                <p class="muted small" style="margin-bottom: 6px;">Banned: {{ $banned->pluck('word')->join(', ') }}</p>
                <p class="muted small" style="margin: 0;">Allowed: {{ $allowed->pluck('word')->join(', ') }}</p>
            </div>
        </aside>
    </div>
@endsection
