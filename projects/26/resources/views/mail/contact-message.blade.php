New message about "{{ $page->title }}"
{{ route('page.public', $page->slug) }}

From: {{ $contact->name }} <{{ $contact->email }}>

{{ $contact->message }}

Reply to this email to answer {{ $contact->name }} directly.
