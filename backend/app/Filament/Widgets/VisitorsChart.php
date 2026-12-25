<?php

namespace App\Filament\Widgets;

use App\Support\Traffic;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class VisitorsChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Visitors and page views by day';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        // One day is a dot, so "Today" still shows the last week for comparison.
        $days = max(7, Traffic::days($this->pageFilters));
        $rows = Traffic::visits($days)->toBase()
            ->selectRaw('date(day) as d, SUM(views) as views, COUNT(DISTINCT visitor) as visitors')
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        $labels = $visitors = $views = [];
        for ($i = 0; $i < $days; $i++) {
            $d = Traffic::from($days)->addDays($i);
            $labels[] = $d->format('d.m');
            $visitors[] = (int) ($rows[$d->toDateString()]->visitors ?? 0);
            $views[] = (int) ($rows[$d->toDateString()]->views ?? 0);
        }

        return [
            'datasets' => [
                ['label' => 'Visitors', 'data' => $visitors, 'borderColor' => '#d03791', 'backgroundColor' => 'rgba(208,55,145,0.15)', 'fill' => true, 'tension' => 0.3],
                ['label' => 'Page views', 'data' => $views, 'borderColor' => '#ffcf4d', 'backgroundColor' => 'rgba(255,207,77,0.05)', 'tension' => 0.3],
            ],
            'labels' => $labels,
        ];
    }
}
