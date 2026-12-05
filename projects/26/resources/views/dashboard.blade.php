@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <section class="page-head">
        <h1>{{ $user->name }}</h1>
        <p class="page-sub">{{ $user->email }} — plan: {{ $plan }}</p>
        <div class="cta-row" style="margin-top: 20px;">
            <form method="POST" action="{{ route('pages.create') }}">
                @csrf
                <button type="submit" class="button">New page</button>
            </form>
            @if ($user->isPaid())
                <a class="button secondary" href="{{ route('brief') }}">Build brief</a>
            @endif
            <a class="button secondary" href="{{ route('rules') }}">Rules</a>
            <a class="button secondary" href="{{ route('billing') }}">Billing</a>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Your pages</h2>
            <p>Proof, last 14 days: page views and contact-form messages.</p>
        </div>
        @if ($pages->count() === 0)
            <p class="lede">No pages yet. "New page" creates a draft.</p>
        @else
            <table>
                <tr><th>Title</th><th>Status</th><th>Views (14 days)</th><th>Messages (14 days)</th><th></th></tr>
                @foreach ($pages as $item)
                    <tr>
                        <td>{{ $item['page']->title }}</td>
                        <td>{{ $item['page']->status }}</td>
                        <td class="num">{{ $item['views'] }}</td>
                        <td class="num">{{ $item['contacts'] }}</td>
                        <td>
                            <a href="{{ route('pages.edit', $item['page']->id) }}">Edit</a>
                            @if ($item['page']->isPublished())
                                <a href="{{ route('page.public', $item['page']->slug) }}">View</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif
    </section>

    <section class="section">
        <div class="section-head">
            <h2>30-day tweak</h2>
            <p>One tweak request per published page, for 30 days after it goes live.</p>
        </div>
        @php $published = $pages->filter(fn ($item) => $item['page']->isPublished()); @endphp
        @if ($published->isEmpty())
            <p class="lede">Publish a page to open its 30-day window.</p>
        @else
            <div class="rows">
                @foreach ($published as $item)
                    @php $tweakPage = $item['page']; @endphp
                    <div class="row-item">
                        <span class="row-num">{{ $tweakPage->tweak_until?->format('j M') ?? '—' }}</span>
                        <div>
                            <h3>{{ $tweakPage->title }}</h3>
                            @if ($tweakPage->canRequestTweak())
                                <p class="muted small">Window open until {{ $tweakPage->tweak_until->format('j M Y') }}.</p>
                                <form method="POST" action="{{ route('pages.tweak', $tweakPage->id) }}">
                                    @csrf
                                    <label for="tweak-{{ $tweakPage->id }}">What should change?</label>
                                    <textarea id="tweak-{{ $tweakPage->id }}" name="body" rows="2" required></textarea>
                                    <button type="submit" class="button secondary" style="margin-top: 10px;">Request a tweak</button>
                                </form>
                            @elseif ($tweakPage->tweakRequested())
                                <p class="muted small" style="margin: 0;">Tweak requested. This page has used its one request.</p>
                            @else
                                <p class="muted small" style="margin: 0;">Tweak window closed.</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Use your own domain</h2>
            <p>Three steps. No DNS automation, no lock-in.</p>
        </div>
        <div class="panel">
            <div class="rows">
                <div class="row-item">
                    <span class="row-num">01</span>
                    <div><h3>Download the HTML file</h3><p>One plain HTML file, no build step.</p></div>
                </div>
                <div class="row-item">
                    <span class="row-num">02</span>
                    <div><h3>Point your domain at it</h3><p>Upload the file to your host and aim your domain's records at that folder.</p></div>
                </div>
                <div class="row-item">
                    <span class="row-num">03</span>
                    <div><h3>Done</h3><p>The page is yours. Change the file any time.</p></div>
                </div>
            </div>
            @php $downloadable = $pages->filter(fn ($item) => $item['page']->isPublished()); @endphp
            <div class="cta-row" style="margin-top: 20px;">
                @forelse ($downloadable as $item)
                    <a class="button secondary" href="{{ route('pages.export', $item['page']->id) }}">Download HTML — {{ $item['page']->title }}</a>
                @empty
                    <p class="muted small" style="margin: 0;">Publish a page to download its HTML file.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-head">
            <h2>Email captures</h2>
        </div>
        @if ($captures->isEmpty())
            <p class="lede">No emails captured yet. The landing and Plain check forms write here.</p>
        @else
            <table>
                <tr><th>Email</th><th>Source</th><th>When</th></tr>
                @foreach ($captures as $capture)
                    <tr>
                        <td>{{ $capture->email }}</td>
                        <td>{{ $capture->source }}</td>
                        <td class="num">{{ $capture->created_at?->toDateString() }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    </section>
@endsection
