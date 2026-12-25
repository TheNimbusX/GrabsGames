<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Any one-off letter in the studio's style: a title, a few paragraphs and one button. */
class StudioLetter extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 8;

    public array $backoff = [60, 300, 900, 1800, 3600, 7200, 21600];

    /** @param  list<string>  $paragraphs */
    public function __construct(
        public string $title,
        public array $paragraphs,
        public ?string $kicker = null,
        public ?string $button = null,
        public ?string $url = null,
        public string $look = 'studio',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->title);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.studio-letter', text: 'mail.plain', with: [
            'theme' => $this->look,
            'lines' => [$this->title, ...$this->paragraphs, trim($this->button.' '.$this->url)],
        ]);
    }
}
