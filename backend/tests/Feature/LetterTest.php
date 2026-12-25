<?php

namespace Tests\Feature;

use App\Mail\ConfirmSubscription;
use App\Mail\ContactReceived;
use App\Mail\PostAnnouncement;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LetterTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        config(['site.frontend_url' => 'http://site.test']);
    }

    private function subscriber(string $locale = 'ru'): Subscriber
    {
        return Subscriber::create(['email' => 'fan@example.com', 'locale' => $locale, 'confirmed_at' => now()]);
    }

    public function test_confirmation_speaks_the_language_of_the_reader(): void
    {
        foreach (['en' => 'One click left', 'ru' => 'Остался один клик', 'es' => 'Te queda un clic'] as $locale => $title) {
            $subscriber = new Subscriber(['email' => 'fan@example.com', 'locale' => $locale, 'token' => 'abc']);
            $letter = (new ConfirmSubscription($subscriber))->locale($locale);
            $letter->assertSeeInHtml($title);
            $letter->assertSeeInHtml('http://site.test/api/subscribe/confirm/abc', false);
            $letter->assertSeeInHtml('http://site.test/media/mail/header-studio.jpg', false);
            $letter->assertSeeInText('http://site.test/api/subscribe/confirm/abc');
            $letter->assertDontSeeInHtml('mail.layout');
        }
    }

    public function test_news_letter_wears_the_colours_of_its_game(): void
    {
        $post = Post::where('slug', 'meet-olympus-games')->firstOrFail();
        $subscriber = $this->subscriber();
        $letter = (new PostAnnouncement($post, $subscriber))->locale('ru');

        $letter->assertSeeInHtml('header-games.jpg', false);
        $letter->assertSeeInHtml('btn-games-l.png', false);
        $letter->assertSeeInHtml('http://site.test/ru/news/meet-olympus-games', false);
        $letter->assertSeeInHtml($subscriber->unsubscribeUrl(), false);
        $letter->assertSeeInText($subscriber->unsubscribeUrl());
        // The cover of the game is already in the header; the post's own picture is shown.
        $letter->assertDontSeeInHtml('/api/img/1280/', false);
        $post->cover = 'news/own.webp';
        (new PostAnnouncement($post, $subscriber))->locale('ru')->assertSeeInHtml('http://site.test/api/img/1280/news/own.webp', false);
    }

    public function test_message_from_the_form_cannot_bring_its_own_html(): void
    {
        $message = new ContactMessage(['name' => '<b>Eve</b>', 'email' => 'eve@example.com', 'topic' => 'press', 'locale' => 'en', 'message' => "Hi\n<img src=x>"]);
        $letter = (new ContactReceived($message))->locale('ru');
        $letter->assertSeeInHtml('Пресса');
        $letter->assertDontSeeInHtml('<img src=x>', false);
        $letter->assertDontSeeInHtml('<b>Eve</b>', false);
        $letter->assertHasReplyTo('eve@example.com');
    }

    public function test_mail_apps_can_unsubscribe_in_one_click(): void
    {
        $subscriber = $this->subscriber();
        $this->post('/api/unsubscribe/'.$subscriber->token, ['List-Unsubscribe' => 'One-Click'])->assertRedirect();
        $this->assertFalse($subscriber->fresh()->isActive());
    }

    public function test_sample_is_sent_to_one_address_and_leaves_no_trace(): void
    {
        config(['mail.default' => 'array']);
        $this->artisan('mail:sample', ['kind' => 'letter', '--to' => 'me@example.com'])->assertSuccessful();
        $sent = Mail::mailer('array')->getSymfonyTransport()->messages();
        $this->assertCount(1, $sent);
        $this->assertSame('me@example.com', $sent[0]->getEnvelope()->getRecipients()[0]->getAddress());
        $this->assertSame(0, Subscriber::count());
        $this->assertLessThan(100_000, strlen($sent[0]->getOriginalMessage()->getHtmlBody()), 'Gmail cuts letters over 102 KB');
    }
}
