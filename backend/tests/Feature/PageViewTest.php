<?php

namespace Tests\Feature;

use App\Filament\Widgets\TrafficBreakdown;
use App\Filament\Widgets\TrafficOverview;
use App\Filament\Widgets\VisitorsChart;
use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $this->withHeader('User-Agent', 'Googlebot/2.1')->postJson('/api/hit', ['path' => '/']);
        $this->withHeaders(['User-Agent' => self::UA, 'DNT' => '1'])->postJson('/api/hit', ['path' => '/']);
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => '/admin/games']);
        $this->withHeader('User-Agent', self::UA)->postJson('/api/hit', ['path' => 'https://evil.example']);
        $this->assertSame(0, PageView::count());
    }

    public function test_dashboard_shows_traffic_widgets(): void
    {
        PageView::create(['day' => now()->toDateString(), 'path' => '/', 'visitor' => str_repeat('a', 16), 'device' => 'desktop']);
        $this->actingAs(User::factory()->create());
        $this->get('/admin')->assertOk()
            ->assertSeeLivewire(TrafficOverview::class)
            ->assertSeeLivewire(VisitorsChart::class)
            ->assertSeeLivewire(TrafficBreakdown::class);

        Livewire::test(TrafficOverview::class)->assertSee('Site traffic')->assertSee('Visitors today');
        Livewire::test(VisitorsChart::class)->assertOk();
        Livewire::test(TrafficBreakdown::class)->assertSee('Top pages, 30 days')->assertSee('desktop');
    }
}
