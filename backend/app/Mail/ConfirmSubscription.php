<?php

namespace App\Mail;

use App\Models\Subscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmSubscription extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Sent by the queue worker, so a slow or unreachable mail server never holds up the form. */
    public int $tries = 8;

    /** Retry for about a day if the mail server is down. */
    public array $backoff = [60, 300, 900, 1800, 3600, 7200, 21600];

    public function __construct(public Subscriber $subscriber) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('mail.confirm.subject'));
    }

    public function content(): Content
    {
        $url = $this->subscriber->confirmUrl();

        return new Content(view: 'mail.confirm-subscription', text: 'mail.plain', with: [
            'url' => $url,
            'lines' => [__('mail.confirm.title'), __('mail.confirm.text'), __('mail.confirm.button').': '.$url, __('mail.confirm.ignore')],
        ]);
    }
}
