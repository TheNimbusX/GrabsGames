<?php

namespace App\Mail;

use App\Models\Game;
use App\Models\Post;
use App\Models\Subscriber;
use App\Support\Locale;
use App\Support\Media;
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
        $title = Locale::pick($this->post->title, $locale);
        $excerpt = Locale::pick($this->post->excerpt, $locale);
        $url = config('site.frontend_url').Locale::prefix($locale).'/news/'.$this->post->slug;
        $unsubscribeUrl = $this->subscriber->unsubscribeUrl();

        return new Content(view: 'mail.post-announcement', text: 'mail.plain', with: [
            'theme' => $this->post->game?->theme ?? 'studio',
            'title' => $title,
            'excerpt' => $excerpt,
            'url' => $url,
            'cover' => $this->cover(),
            'unsubscribeUrl' => $unsubscribeUrl,
            'lines' => [$title, $excerpt, __('mail.post.button').': '.$url, __('mail.post.why').' '.__('mail.post.unsubscribe').': '.$unsubscribeUrl],
        ]);
    }

    /** The post's own picture; the plain cover of a game is left out, the header already shows that art. */
    private function cover(): ?string
    {
        $cover = $this->post->cover;
        if (! $cover || Game::where('cover', $cover)->exists()) {
            return null;
        }
        $url = Media::sized($cover, 1280);

        return str_starts_with($url, '/') ? config('site.frontend_url').$url : $url;
    }
}
