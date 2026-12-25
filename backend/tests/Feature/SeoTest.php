<?php

namespace Tests\Feature;

use App\Filament\Resources\Games\Pages\EditGame;
use App\Jobs\SubmitToIndexNow;
use App\Models\Game;
use App\Models\Post;
use App\Models\StudioProfile;
use App\Models\User;
use Database\Seeders\ContentUpdate20261225;
use Database\Seeders\SiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiteSeeder::class);
    }

    public function test_search_texts_are_localised_and_follow_the_release_label(): void
    {
        $this->seed(ContentUpdate20261225::class);
        Game::where('slug', 'olympus-games')->first()->update(['release_label' => ['en' => 'May 2027', 'ru' => 'Май 2027', 'es' => 'Mayo de 2027']]);

        foreach (['en' => 'May 2027', 'ru' => 'Май 2027', 'es' => 'Mayo de 2027'] as $locale => $release) {
            $game = $this->getJson("/api/games/olympus-games?locale=$locale")->assertOk()->json('data');
            $this->assertStringContainsString("$release.", $game['seoDescription']);
            $this->assertStringContainsString($release, $game['faq'][0]['answer']);
            $this->assertStringNotContainsString('{release}', json_encode($game));
        }
        foreach (Game::all() as $game) {
            foreach (['en', 'ru', 'es'] as $locale) {
                $data = $this->getJson("/api/games/{$game->slug}?locale=$locale")->json('data');
                $this->assertLessThanOrEqual(65, mb_strlen($data['seoTitle']), $data['seoTitle']);
                $this->assertLessThanOrEqual(175, mb_strlen($data['seoDescription']), $data['seoDescription']);
                $this->assertCount(5, $data['faq']);
            }
        }
    }

    public function test_content_update_keeps_texts_edited_by_hand(): void
    {
        $game = Game::where('slug', 'olympus-games')->first();
        $game->update(['seo_title' => ['en' => 'Mine']]);
        $this->seed(ContentUpdate20261225::class);
        $this->assertSame(['en' => 'Mine'], $game->fresh()->seo_title);
        $this->assertNotEmpty($game->fresh()->faq);
    }

    public function test_verification_codes_accept_a_whole_tag(): void
    {
        $this->assertNull($this->getJson('/api/site')->json('verification'));
        StudioProfile::current()->update([
            'verify_google' => '<meta name="google-site-verification" content="abc-123" />',
            'verify_yandex' => ' 0f1e2d ',
            'verify_bing' => '',
        ]);
        $this->assertSame(['google' => 'abc-123', 'yandex' => '0f1e2d'], $this->getJson('/api/site')->json('verification'));
    }

    public function test_changed_pages_are_reported_only_by_the_real_site(): void
    {
        Queue::fake();
        Game::first()->touch();
        Queue::assertNothingPushed();

        $this->app->detectEnvironment(fn () => 'production');
        Post::create(['slug' => 'draft', 'title' => ['en' => 'Draft']]);
        Queue::assertNothingPushed();
        Post::create(['slug' => 'big-news', 'title' => ['en' => 'Big news'], 'published_at' => now()->subMinute()]);
        Queue::assertPushed(SubmitToIndexNow::class, fn (SubmitToIndexNow $job) => $job->paths === ['/', '/news', '/news/big-news']);
    }

    public function test_index_now_gets_every_language(): void
    {
        config(['site.frontend_url' => 'https://site.test', 'site.indexnow_key' => 'k3y']);
        Http::fake();
        (new SubmitToIndexNow(['/', '/news']))->handle();
        Http::assertSent(fn ($request) => $request['host'] === 'site.test' && $request['keyLocation'] === 'https://site.test/k3y.txt'
            && $request['urlList'] === ['https://site.test/', 'https://site.test/ru', 'https://site.test/es', 'https://site.test/news', 'https://site.test/ru/news', 'https://site.test/es/news']);
    }

    public function test_index_now_key_file_matches_the_config(): void
    {
        $key = config('site.indexnow_key');
        $this->assertStringEqualsFile(base_path("../frontend/public/$key.txt"), $key);
    }

    public function test_admin_forms_open_with_the_new_fields(): void
    {
        $this->seed(ContentUpdate20261225::class);
        $this->actingAs(User::factory()->create());
        Livewire::test(EditGame::class, ['record' => Game::first()->getKey()])
            ->assertSee('Questions and answers')->assertSee('Search engines')
            ->call('save')->assertHasNoFormErrors();
        $this->assertCount(5, Game::first()->faq);
    }
}
