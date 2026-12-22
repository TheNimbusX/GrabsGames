<?php

namespace Tests\Feature;

use App\Mail\ConfirmSubscription;
use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use App\Models\Game;
use App\Models\Post;
use App\Models\Subscriber;
use Database\Seeders\ContentUpdate20261222;
use Database\Seeders\SiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class SiteApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteSeeder::class);
        config(['site.contact_mail_to' => 'studio@example.com', 'site.frontend_url' => 'http://site.test']);
        RateLimiter::clear('forms');
    }

    public function test_site_payload_is_localised(): void
    {
        $this->getJson('/api/site?locale=ru')
            ->assertOk()
            ->assertJsonPath('locale', 'ru')
            ->assertJsonPath('hero.title', "Grab's Games\nИнди-игры про греческих богов")
            ->assertJsonCount(2, 'founder.facts')
            ->assertJsonPath('founder.name', 'Denis Grab')
            ->assertJsonCount(2, 'games')
            ->assertJsonPath('games.0.release', 'Февраль 2027');
    }

    public function test_unknown_locale_falls_back_to_english(): void
    {
        $this->getJson('/api/site?locale=de')->assertJsonPath('locale', 'en')->assertJsonPath('hero.title', "Grab's Games\nIndie games about Greek gods");
    }

    public function test_animated_scenes_are_filled_once_and_localised(): void
    {
        $this->getJson('/api/games/olympus-games')->assertOk()->assertJsonCount(0, 'data.scenes');

        $this->seed(ContentUpdate20261222::class);
        $this->getJson('/api/games/olympus-games?locale=ru')
            ->assertJsonCount(6, 'data.scenes')
            ->assertJsonPath('data.scenes.0.src', '/storage/games/olympus-games/scenes/last-sheep.mp4')
            ->assertJsonPath('data.scenes.0.srcSmall', '/storage/games/olympus-games/scenes/last-sheep-small.mp4')
            ->assertJsonPath('data.scenes.0.thumb', '/api/img/320/games/olympus-games/scenes/last-sheep.webp')
            ->assertJsonPath('data.scenes.0.caption', 'Извини, эта овца занята.');

        // Scenes edited in the admin survive a second run.
        $game = Game::where('slug', 'olympus-games')->first();
        $game->update(['scenes' => array_slice($game->scenes, 0, 2)]);
        $this->seed(ContentUpdate20261222::class);
        $this->getJson('/api/games/olympus-games')->assertJsonCount(2, 'data.scenes');
    }

    public function test_game_page_and_media_urls(): void
    {
        $this->getJson('/api/games/olympus-games?locale=es')
            ->assertOk()
            ->assertJsonPath('data.release', 'Primer trimestre de 2027')
            ->assertJsonPath('data.logo', '/storage/games/olympus-games/logo.png')
            ->assertJsonCount(5, 'data.features');

        $this->getJson('/api/games/nope')->assertNotFound();
    }

    public function test_only_published_posts_are_listed(): void
    {
        $this->getJson('/api/posts')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson('/api/posts/meet-olympus-games')->assertNotFound();

        Post::where('slug', 'meet-olympus-games')->update(['published_at' => now()->subMinute()]);
        $this->getJson('/api/posts/meet-olympus-games?locale=ru')->assertOk()->assertJsonPath('data.title', 'Знакомьтесь: Olympus Games');
    }

    public function test_contact_form_saves_and_mails(): void
    {
        Mail::fake();

        $this->postJson('/api/contact', [
            'name' => 'Publisher', 'email' => 'pub@example.com', 'topic' => 'business',
            'message' => 'We would like to talk about your game.', 'locale' => 'es',
        ])->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'pub@example.com', 'locale' => 'es']);
        Mail::assertQueued(ContactReceived::class, fn ($m) => $m->hasTo('studio@example.com'));
    }

    public function test_contact_form_validates_and_ignores_bots(): void
    {
        Mail::fake();

        $this->postJson('/api/contact', ['name' => '', 'email' => 'bad', 'topic' => 'x', 'message' => 'short'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'topic', 'message']);

        $this->postJson('/api/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'topic' => 'other', 'message' => 'Buy cheap things now', 'website' => 'x',
        ])->assertCreated();

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_forms_are_rate_limited(): void
    {
        Mail::fake();
        $payload = ['name' => 'A', 'email' => 'a@example.com', 'topic' => 'other', 'message' => 'Hello there, a test message.'];
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/contact', $payload)->assertCreated();
        }
        $this->postJson('/api/contact', $payload)->assertStatus(429);
    }

    public function test_double_opt_in_subscription(): void
    {
        Mail::fake();

        $this->postJson('/api/subscribe', ['email' => 'Fan@Example.com', 'consent' => true, 'locale' => 'ru'])->assertCreated();
        $subscriber = Subscriber::firstOrFail();
        $this->assertSame('fan@example.com', $subscriber->email);
        $this->assertSame('ru', $subscriber->locale);
        $this->assertFalse($subscriber->isActive());
        Mail::assertQueued(ConfirmSubscription::class, fn ($m) => $m->hasTo('fan@example.com') && $m->locale === 'ru');

        $this->get('/api/subscribe/confirm/'.$subscriber->token)
            ->assertRedirect('http://site.test/ru/subscription?status=confirmed');
        $this->assertTrue($subscriber->fresh()->isActive());

        $this->get('/api/unsubscribe/'.$subscriber->token)
            ->assertRedirect('http://site.test/ru/subscription?status=unsubscribed');
        $this->assertFalse($subscriber->fresh()->isActive());

        $this->get('/api/subscribe/confirm/wrong-token')
            ->assertRedirect('http://site.test/subscription?status=invalid');
    }

    public function test_subscription_requires_consent(): void
    {
        $this->postJson('/api/subscribe', ['email' => 'fan@example.com'])->assertUnprocessable()->assertJsonValidationErrors(['consent']);
    }
}
