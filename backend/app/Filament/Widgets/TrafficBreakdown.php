<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;

/** Top pages, sources, languages and devices over the last 30 days. */
class TrafficBreakdown extends Widget
{
    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.traffic-breakdown';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $base = fn () => PageView::where('day', '>=', Carbon::today()->subDays(29)->toDateString());
        $top = fn (string $column, int $limit = 8) => $base()
            ->selectRaw("COALESCE($column, '') as label, COUNT(*) as views, COUNT(DISTINCT day || visitor) as visitors")
            ->groupBy('label')
            ->orderByDesc('visitors')
            ->limit($limit)
            ->get();

        return [
            'pages' => $top('path', 10),
            'sources' => $base()
                ->selectRaw("COALESCE(source, referrer_host, '') as label, COUNT(*) as views, COUNT(DISTINCT day || visitor) as visitors")
                ->groupBy('label')
                ->orderByDesc('visitors')
                ->limit(10)
                ->get(),
            'locales' => $top('locale', 3),
            'devices' => $top('device', 3),
        ];
    }
}
