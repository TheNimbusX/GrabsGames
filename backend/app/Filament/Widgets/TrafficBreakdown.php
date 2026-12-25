<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use App\Models\Visit;
use App\Support\Traffic;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

/** Where visitors are, where they came from, what they opened and which links they followed. */
class TrafficBreakdown extends Widget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.traffic-breakdown';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $days = Traffic::days($this->pageFilters);
        $top = fn (string $sql, int $limit = 10) => Traffic::visits($days)->toBase()
            ->selectRaw("COALESCE($sql, '') as label, SUM(views) as views, COUNT(DISTINCT day || visitor) as visitors")
            ->groupBy('label')
            ->orderByDesc('visitors')
            ->orderByDesc('views')
            ->limit($limit)
            ->get();

        return ['tables' => [
            'Countries' => [$top('country')->each(fn ($r) => $r->label = (string) Visit::nameOfCountry($r->label)), 'Unknown'],
            'Cities' => [$top("city || CASE WHEN region IS NOT NULL AND region <> city THEN ', ' || region ELSE '' END || ' · ' || country", 15), 'Unknown'],
            'Where visitors come from' => [$top('COALESCE(source, referrer_host)'), 'Direct / unknown'],
            'Pages' => [$this->pages($days), 'Unknown'],
            'Links they followed' => [$this->clicks($days), 'Unknown'],
            'Browser' => [$top('browser', 8), 'Unknown'],
            'System' => [$top('os', 8), 'Unknown'],
            'Device' => [$top('device', 3), 'Unknown'],
            'Site language' => [$top('locale', 3), 'Unknown'],
        ]];
    }

    private function pages(int $days): Collection
    {
        return PageView::query()->toBase()
            ->whereIn('visit_id', Traffic::visits($days)->select('id'))
            ->selectRaw('path as label, COUNT(*) as views, COUNT(DISTINCT day || visitor) as visitors')
            ->groupBy('path')
            ->orderByDesc('visitors')
            ->orderByDesc('views')
            ->limit(15)
            ->get();
    }

    private function clicks(int $days): Collection
    {
        return Traffic::visits($days)->whereNotNull('clicks')->get(['clicks'])
            ->flatMap(fn (Visit $v) => collect($v->clicks)->countBy()->map(fn (int $n, string $host) => ['label' => $host, 'views' => $n])->values())
            ->groupBy('label')
            ->map(fn (Collection $rows, string $host) => (object) ['label' => $host, 'visitors' => $rows->count(), 'views' => $rows->sum('views')])
            ->sortByDesc('visitors')
            ->take(10)
            ->values();
    }
}
