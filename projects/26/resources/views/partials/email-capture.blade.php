{{-- Free email capture: the plain template and the free before/after. --}}
<div class="card" id="email-capture">
    <h2>Get the plain template, free.</h2>
    <p class="muted">One email. I send the plain page template and a before/after of your current page. No newsletter, no funnel.</p>
    <form method="POST" action="{{ route('email-capture.store') }}">
        @csrf
        <input type="hidden" name="source" value="{{ $source ?? 'landing' }}">
        <label for="capture-email-{{ $source ?? 'landing' }}">Your email</label>
        <input type="email" id="capture-email-{{ $source ?? 'landing' }}" name="email" value="{{ old('email') }}" required>
        <div class="row">
            <button type="submit" class="button">Send me the template</button>
        </div>
    </form>
</div>
