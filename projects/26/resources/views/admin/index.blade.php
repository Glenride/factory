@extends('layouts.app')

@section('title', 'Back end')

@section('content')
    <section class="page-head">
        <h1>Back end</h1>
        <p class="page-sub">Every draft, capture, tweak, and contact. Admin only.</p>
    </section>

    <section class="section">
        <div class="section-head"><h2>Pages ({{ $pages->count() }})</h2></div>
        @if ($pages->count() === 0)
            <p class="lede">No pages yet.</p>
        @else
            <table>
                <thead><tr><th>Title</th><th>Owner</th><th>Status</th><th>Updated</th></tr></thead>
                <tbody>
                @foreach ($pages as $page)
                    <tr>
                        <td>{{ $page->title ?: '(untitled draft)' }}</td>
                        <td>{{ $page->owner?->email }}</td>
                        <td>{{ $page->status }}</td>
                        <td>{{ $page->updated_at?->format('M j, g:ia') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section class="section">
        <div class="section-head"><h2>Email captures ({{ $captures->count() }})</h2></div>
        @if ($captures->count() === 0)
            <p class="lede">No captures yet.</p>
        @else
            <table>
                <thead><tr><th>Email</th><th>When</th></tr></thead>
                <tbody>
                @foreach ($captures as $capture)
                    <tr><td>{{ $capture->email }}</td><td>{{ $capture->created_at?->format('M j, g:ia') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section class="section">
        <div class="section-head"><h2>Tweak requests ({{ $tweaks->count() }})</h2></div>
        @if ($tweaks->count() === 0)
            <p class="lede">No tweak requests yet.</p>
        @else
            <table>
                <thead><tr><th>Page</th><th>Request</th><th>When</th></tr></thead>
                <tbody>
                @foreach ($tweaks as $tweak)
                    <tr><td>#{{ $tweak->page_id }}</td><td>{{ $tweak->body ?? $tweak->request ?? '' }}</td><td>{{ $tweak->created_at }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section class="section">
        <div class="section-head"><h2>Contact messages ({{ $contacts->count() }})</h2></div>
        @if ($contacts->count() === 0)
            <p class="lede">No contact messages yet.</p>
        @else
            <table>
                <thead><tr><th>From</th><th>Message</th><th>When</th></tr></thead>
                <tbody>
                @foreach ($contacts as $contact)
                    <tr><td>{{ $contact->email }}</td><td>{{ $contact->message }}</td><td>{{ $contact->created_at?->format('M j, g:ia') }}</td></tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section class="section">
        <div class="section-head"><h2>Users ({{ $users->count() }})</h2></div>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Admin</th><th>Plan</th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->is_admin ? 'yes' : '' }}</td><td>{{ $u->planName() }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </section>
@endsection
