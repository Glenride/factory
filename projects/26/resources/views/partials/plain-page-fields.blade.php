{{-- The customer's plain page, exactly as a visitor reads it. --}}
<h1>{{ $page->title }}</h1>
@if ($page->offer)
    <p>{{ $page->offer }}</p>
@endif
@if ($page->audience)
    <p>Who it is for: {{ $page->audience }}</p>
@endif
@if ($page->why)
    <p>Why it matters: {{ $page->why }}</p>
@endif
@if ($page->proof)
    <p>{{ $page->proof }}</p>
@endif
@if ($page->cta)
    <p>{{ $page->cta }}</p>
@endif
@if ($page->contact)
    <p class="doc-contact">Contact: {{ $page->contact }}</p>
@endif
