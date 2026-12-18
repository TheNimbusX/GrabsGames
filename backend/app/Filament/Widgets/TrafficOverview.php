<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class TrafficOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Site traffic';

    protected ?string $description = 'Counted without cookies. Bots and Do Not Track visitors are left out.';

    protected function getStats(): array
    {
        $today = Carbon::today();
        $daily = $this->dailyVisitors(14);

        return [
            Stat::make('Visitors today', $this->visitors($today, $today))
                ->description('Yesterday: '.$this->visitors($today->copy()->subDay(), $today->copy()->subDay()))
                ->chart($daily)
                ->color('primary'),
            Stat::make('Visitors, 7 days', $this->visitors($today->copy()->subDays(6), $today)),
            Stat::make('Visitors, 30 days', $this->visitors($today->copy()->subDays(29), $today)),
            Stat::make('Page views, 30 days', PageView::where('day', '>=', $today->copy()->subDays(29))->count()),
        ];
    }

    /** Unique visitors summed per day (the daily salt makes cross-day uniques impossible by design). */
    private function visitors(Carbon $from, Carbon $to): int
    {
        return (int) PageView::query()
            ->whereBetween('day', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('day, COUNT(DISTINCT visitor) as v')
            ->groupBy('day')
            ->get()
            ->sum('v');
    }

    /** @return array<int, int> */
    private function dailyVisitors(int $days): array
    {
        $rows = PageView::query()
            ->where('day', '>=', Carbon::today()->subDays($days - 1)->toDateString())
            ->selectRaw('day, COUNT(DISTINCT visitor) as v')
            ->groupBy('day')
            ->pluck('v', 'day');

        $out = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i)->toDateString();
            $out[] = (int) ($rows[$d] ?? $rows[$d.' 00:00:00'] ?? 0);
        }

        return $out;
    }
}
