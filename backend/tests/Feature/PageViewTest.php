<?php

namespace Tests\Feature;

use App\Console\Commands\StatsBackfill;
use App\Filament\Resources\Visits\Pages\ListVisits;
use App\Filament\Widgets\TrafficBreakdown;
use App\Filament\Widgets\TrafficOverview;
use App\Filament\Widgets\VisitorsChart;
use App\Models\PageView;
use App\Models\User;
use App\Models\Visit;
use App\Support\DataCentre;
use App\Support\Geo;
use App\Support\OwnDevices;
use App\Support\Traffic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class PageViewTest extends TestCase
{
    use RefreshDatabase;

    private const UA = 'Mozilla/5.0 (Windows NT 10.0) AppleWebKit/537.36 Chrome/130 Safari/537.36';

    public function test_a_visit_is_counted_without_personal_data(): void
    {
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', [
            'path' => '/ru/games/olympus-games?x=1', 'referrer' => 'https://www.tiktok.com/@someone', 'locale' => 'ru', 'w' => 390,
        ])->assertNoContent();

        $view = PageView::sole();
        $this->assertSame('/ru/games/olympus-games', $view->path);
        $this->assertSame('tiktok.com', $view->referrer_host);
        $this->assertSame('mobile', $view->device);
        $this->assertSame(16, strlen($view->visitor));
        $this->assertStringNotContainsString('127.0.0.1', json_encode($view->toArray()));
    }

    public function test_same_visitor_counts_once_per_day(): void
    {
        foreach (['/', '/news', '/'] as $path) {
            $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => $path]);
        }
        $this->assertSame(3, PageView::count());
        $this->assertSame(1, PageView::distinct()->count('visitor'));
    }

    public function test_bots_do_not_track_and_admin_paths_are_ignored(): void
    {
        foreach (['Googlebot/2.1', 'Mozilla/5.0 (compatible; Dataprovider.com)', self::UA.' Claude/19.5'] as $ua) {
            $this->withHeader('User-Agent', $ua)->postJson('/api/hit', ['path' => '/']);
        }
        $this->withHeaders(['User-Agent' => self::UA, 'DNT' => '1'])->postJson('/api/hit', ['path' => '/']);
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => '/admin/games']);
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => 'https://evil.example']);
        $this->assertSame(0, PageView::count());
    }

    public function test_pages_opened_in_a_row_make_one_visit(): void
    {
        $this->hit('/', ['referrer' => 'https://www.reddit.com/r/games', 'w' => 1440]);
        $this->travel(3)->minutes();
        $this->hit('/games/olympus-games');
        $visit = Visit::sole();
        $this->assertSame([2, '/', '/games/olympus-games', 'reddit.com', 'Chrome', 'Windows', false],
            [$visit->views, $visit->entry_path, $visit->exit_path, $visit->referrer_host, $visit->browser, $visit->os, $visit->is_own]);

        $this->travel(31)->minutes();
        $this->hit('/news');
        $this->assertSame(2, Visit::count());
    }

    public function test_time_on_page_and_followed_links_are_added_to_the_visit(): void
    {
        $this->hit('/');
        $this->hit('/', ['type' => 'leave', 'seconds' => 20]);
        $this->hit('/', ['type' => 'leave', 'seconds' => 45]);
        $this->hit('/news');
        $this->hit('/news', ['type' => 'leave', 'seconds' => 999999]);
        $this->hit('/news', ['type' => 'click', 'to' => 'https://grabsgames.itch.io/defense-of-olympus?x=1']);

        $visit = Visit::sole();
        $this->assertSame(45 + 1800, $visit->seconds);
        $this->assertSame(['grabsgames.itch.io'], $visit->clicks);
        $this->assertSame(2, PageView::count());
    }

    public function test_place_comes_from_the_local_database(): void
    {
        if (! is_file(Geo::path())) {
            $this->markTestSkipped('Run php artisan geo:update first.');
        }
        $this->withServerVariables(['REMOTE_ADDR' => '8.8.8.8'])->hit('/');
        $visit = Visit::sole();
        $this->assertSame('US', $visit->country);
        $this->assertNotNull($visit->city);
        $this->assertStringContainsString('United States', $visit->place());
        $this->assertStringNotContainsString('8.8.8.8', json_encode([$visit->toArray(), PageView::sole()->toArray()]));
        $this->assertSame(['country' => null, 'region' => null, 'city' => null], Geo::lookup('192.168.1.10'));
    }

    public function test_data_centres_are_told_from_ordinary_networks(): void
    {
        foreach ([[16509, 'Amazon.com, Inc.'], [16276, 'OVH SAS'], [133499, 'HostRoyale Technologies Pvt Ltd'], [212238, 'Datacamp Limited'], [200350, 'Yandex.Cloud LLC']] as [$number, $name]) {
            $this->assertTrue(DataCentre::is($number, $name), $name);
        }
        // Cloudflare carries iCloud Private Relay, the rest are home and phone providers.
        foreach ([[13335, 'Cloudflare, Inc.'], [12479, 'Orange Espagne SA'], [12430, 'VODAFONE ESPANA S.A.U.'], [8359, 'MTS PJSC'], [7922, 'Comcast Cable Communications, LLC']] as [$number, $name]) {
            $this->assertFalse(DataCentre::is($number, $name), $name);
        }
        $this->assertNull(DataCentre::of('192.168.1.10'));
        if (is_file(Geo::networkPath())) {
            $this->assertSame('Google LLC', DataCentre::of('8.8.8.8'));
        }
    }

    public function test_bots_from_data_centres_are_hidden_and_people_behind_a_vpn_are_not(): void
    {
        $this->hit('/');
        $home = Visit::sole();
        $make = fn (string $letter, array $data) => Visit::create($data + ['visitor' => str_repeat($letter, 16), 'hosting' => 'Amazon.com, Inc.', 'locale' => 'en']
            + $home->only(['day', 'started_at', 'last_seen_at', 'entry_path', 'exit_path']));
        $bot = $make('a', ['seconds' => 3]);
        // A crawler that walked on to the Russian pages.
        $crawler = $make('e', ['locale' => 'ru', 'views' => 2]);
        $readers = [$make('b', ['seconds' => 40]), $make('c', ['clicks' => ['discord.gg']]), $make('d', ['entry_path' => '/ru/news'])];

        $this->assertEqualsCanonicalizing([$home->id, ...array_column($readers, 'id')], Visit::guests()->pluck('id')->all());

        $this->actingAs(User::factory()->create());
        Livewire::test(TrafficOverview::class)->assertSee('4 visits')->assertSee('bots hidden: 2');
        Livewire::test(ListVisits::class)->assertCanSeeTableRecords([$home, ...$readers])->assertCanNotSeeTableRecords([$bot, $crawler])
            ->filterTable('people', false)->assertCanSeeTableRecords([$home, ...$readers, $bot])
            ->mountTableAction('view', $bot)->assertMountedActionModalSee('Amazon.com, Inc.');
    }

    public function test_the_studio_is_not_counted(): void
    {
        // A browser with the cookie.
        $this->withCredentials()->withUnencryptedCookie(OwnDevices::COOKIE, '1')->hit('/');
        $this->assertSame(0, Visit::count());

        // Opening the admin panel marks the browser and its network...
        $this->actingAs(User::factory()->create());
        $response = $this->withServerVariables(['REMOTE_ADDR' => '5.5.5.5'])->get('/admin')->assertOk();
        $this->assertSame('1', $response->getCookie(OwnDevices::COOKIE, false)->getValue());

        // ...so a phone on the same Wi-Fi is left out as well, and a stranger is not.
        $this->flushHeaders();
        $this->unencryptedCookies = [];
        $this->withServerVariables(['REMOTE_ADDR' => '5.5.5.5'])->hit('/');
        $this->assertSame(0, Visit::count());
        $this->withServerVariables(['REMOTE_ADDR' => '6.6.6.6'])->hit('/');
        $this->assertSame(1, Visit::count());
    }

    public function test_signed_out_visitors_of_the_login_page_are_not_marked_as_own(): void
    {
        $response = $this->get('/admin/login')->assertOk();
        $this->assertNull($response->getCookie(OwnDevices::COOKIE, false));
        $this->hit('/');
        $this->assertSame(1, Visit::count());
    }

    public function test_the_ignore_link_marks_a_device_and_can_be_undone(): void
    {
        $this->get('/api/ignore-me')->assertOk()->assertSee('больше не учитывается')->assertCookie(OwnDevices::COOKIE, '1', false);
        $this->get('/api/ignore-me?undo=1')->assertOk()->assertCookieExpired(OwnDevices::COOKIE);
    }

    public function test_old_views_are_turned_into_visits_from_the_log(): void
    {
        $at = Carbon::parse('2026-12-20 10:00:00', 'UTC');
        foreach ([['a', '/', 0], ['a', '/news', 60], ['b', '/ru', 120]] as [$who, $path, $shift]) {
            (new PageView)->forceFill(['day' => '2026-12-20', 'path' => $path, 'visitor' => str_repeat($who, 16), 'created_at' => $at->copy()->addSeconds($shift)])->save();
        }
        $line = fn (string $ip, string $time, string $url, string $page) => "$ip - - [20/Dec/2026:$time +0000] \"POST $url HTTP/2.0\" 204 0 \"https://grabsgames.fun$page\" \"".self::UA."\"\n";
        $log = $line('8.8.8.8', '10:00:01', '/api/hit', '/').$line('8.8.8.8', '10:01:00', '/api/hit', '/news').$line('9.9.9.9', '10:02:00', '/api/hit', '/ru')
            .str_repeat($line('9.9.9.9', '10:03:00', '/livewire/update', '/admin'), 6);

        $command = new StatsBackfill;
        $stream = fopen('php://memory', 'r+');
        fwrite($stream, $log);
        rewind($stream);
        $this->assertSame([3, 3, 1], $command->rebuild($stream, false));

        $this->assertSame(2, Visit::count());
        $guest = Visit::guests()->sole();
        $this->assertSame([2, '/', '/news', 'Chrome'], [$guest->views, $guest->entry_path, $guest->exit_path, $guest->browser]);
        $this->assertSame('2026-12-20 10:00:00', $guest->started_at->toDateTimeString());
    }

    public function test_dashboard_shows_traffic_widgets(): void
    {
        $this->hit('/', ['w' => 1440]);
        $this->hit('/', ['type' => 'click', 'to' => 'https://discord.gg/x']);
        Visit::sole()->update(['country' => 'ES', 'region' => 'Catalonia', 'city' => 'Barcelona']);
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()
            ->assertSeeLivewire(TrafficOverview::class)
            ->assertSeeLivewire(VisitorsChart::class)
            ->assertSeeLivewire(TrafficBreakdown::class);

        Livewire::test(TrafficOverview::class)->assertSee('On the site now')->assertSee('Visitors today');
        Livewire::test(VisitorsChart::class)->assertOk();
        foreach (array_keys(Traffic::PERIODS) as $period) {
            Livewire::test(TrafficBreakdown::class, ['pageFilters' => ['period' => (string) $period]])
                ->assertSee('Barcelona, Catalonia · ES')->assertSee('Spain')->assertSee('discord.gg')->assertSee('desktop');
        }
    }

    public function test_journal_lists_guests_and_opens_a_visit(): void
    {
        $this->hit('/ru/news');
        $guest = Visit::sole();
        $guest->update(['country' => 'ES', 'region' => 'Catalonia', 'city' => 'Barcelona', 'seconds' => 75]);
        $own = Visit::create(['is_own' => true, 'visitor' => str_repeat('f', 16)] + $guest->only(['day', 'started_at', 'last_seen_at', 'entry_path', 'exit_path']));
        $this->actingAs(User::factory()->create());
        $this->get('/admin/visits')->assertOk()->assertSee('Barcelona');

        Livewire::test(ListVisits::class)
            ->assertCanSeeTableRecords([$guest])->assertCanNotSeeTableRecords([$own])
            ->assertSee('1 min 15 s')
            ->mountTableAction('view', $guest)->assertMountedActionModalSee(['/ru/news', 'Barcelona, Catalonia, Spain']);
        Livewire::test(ListVisits::class)->filterTable('country', ['FR'])->assertCanNotSeeTableRecords([$guest]);
        Livewire::test(ListVisits::class)->filterTable('guests', false)->assertCanSeeTableRecords([$guest, $own]);
    }

    private function hit(string $path, array $data = []): void
    {
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => $path] + $data)->assertNoContent();
    }
}
