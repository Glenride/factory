<?php

namespace App\Mail;

use App\Models\Page;
use App\Models\PageContact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Page $page,
        public PageContact $contact,
    ) {
    }

    /**
     * The owner gets the page's own headline in the subject and can reply
     * straight to the visitor.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New message about '.$this->page->title,
            replyTo: [new Address($this->contact->email, $this->contact->name)],
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact-message');
    }
}
