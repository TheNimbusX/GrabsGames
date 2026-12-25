<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Sent by the queue worker, so a slow or unreachable mail server never holds up the form. */
    public int $tries = 8;

    /** Retry for about a day if the mail server is down. */
    public array $backoff = [60, 300, 900, 1800, 3600, 7200, 21600];

    public function __construct(public ContactMessage $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: '[GrabsGames] '.__('mail.contact.topics.'.$this->contact->topic).': '.$this->contact->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-received', text: 'mail.plain', with: ['lines' => [
            __('mail.contact.topic').': '.__('mail.contact.topics.'.$this->contact->topic),
            $this->contact->name.' <'.$this->contact->email.'>',
            $this->contact->message,
            __('mail.contact.hint'),
        ]]);
    }
}
