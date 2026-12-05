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
