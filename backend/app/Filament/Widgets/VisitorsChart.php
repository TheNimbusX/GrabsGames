<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class VisitorsChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Visitors and page views, last 30 days';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $from = Carbon::today()->subDays(29);
        $rows = PageView::query()
            ->where('day', '>=', $from->toDateString())
            ->selectRaw('day, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
            ->groupBy('day')
            ->get()
            ->keyBy(fn ($r) => Carbon::parse($r->day)->toDateString());

        $labels = $visitors = $views = [];
        for ($i = 0; $i < 30; $i++) {
            $d = $from->copy()->addDays($i);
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
