<?php

namespace App\Mail;

use App\Models\Post;
use App\Models\Subscriber;
use App\Support\Locale;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class PostAnnouncement extends Mailable
{
    use Queueable, SerializesModels;

    public int $tries = 8;

    public array $backoff = [60, 300, 900, 1800, 3600, 7200, 21600];

    public function __construct(public Post $post, public Subscriber $subscriber) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: Locale::pick($this->post->title, $this->subscriber->locale));
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<'.$this->subscriber->unsubscribeUrl().'>',
            'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
        ]);
    }

    public function content(): Content
    {
        $locale = $this->subscriber->locale;

        return new Content(markdown: 'mail.post-announcement', with: [
            'title' => Locale::pick($this->post->title, $locale),
            'excerpt' => Locale::pick($this->post->excerpt, $locale),
            'url' => config('site.frontend_url').Locale::prefix($locale).'/news/'.$this->post->slug,
            'unsubscribeUrl' => $this->subscriber->unsubscribeUrl(),
        ]);
    }
}
