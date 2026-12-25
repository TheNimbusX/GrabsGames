<?php

namespace App\Filament\Widgets;

use App\Models\Visit;
use App\Support\Traffic;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class TrafficOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;

    protected ?string $heading = 'Site traffic';

    protected ?string $description = 'Without your own devices, bots and visitors who send Do Not Track.';

    protected function getStats(): array
    {
        $days = Traffic::days($this->pageFilters);
        $period = $days === 1 ? 'today' : Traffic::PERIODS[(string) $days];
        $visits = fn () => Traffic::visits($days);
        $count = $visits()->count();
        $bots = Visit::where('is_own', false)->where('day', '>=', Traffic::from($days)->toDateString())->count() - $count;
        $yesterday = Visit::guests()->whereDate('day', Carbon::yesterday()->toDateString());

        return [
            Stat::make('On the site now', Traffic::visitors(Visit::guests()->where('last_seen_at', '>=', now()->subMinutes(5))))
                ->description('Last 5 minutes'),
            Stat::make('Visitors today', Traffic::visitors(Traffic::visits(1)))
                ->description('Yesterday: '.Traffic::visitors($yesterday))
                ->chart($this->dailyVisitors(14))
                ->color('primary'),
            Stat::make("Visitors, $period", Traffic::visitors($visits()))
                ->description("$count visits, ".(int) $visits()->sum('views').' page views'.($bots ? ", bots hidden: $bots" : '')),
            Stat::make("Time on site, $period", Traffic::duration((int) round((float) $visits()->where('seconds', '>', 0)->avg('seconds'))))
                ->description($count ? round($visits()->sum('views') / $count, 1).' pages per visit' : 'Average per visit'),
        ];
    }

    /** @return array<int, int> */
    private function dailyVisitors(int $days): array
    {
        $rows = Traffic::visits($days)->toBase()->selectRaw('date(day) as d, COUNT(DISTINCT visitor) as v')->groupBy('d')->pluck('v', 'd');

        return array_map(
            fn (int $ago) => (int) ($rows[Carbon::today()->subDays($ago)->toDateString()] ?? 0),
            range($days - 1, 0),
        );
    }
}
