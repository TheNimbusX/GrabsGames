<?php

namespace App\Support;

use App\Models\Visit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/** Shared queries of the dashboard widgets: the studio's own visits and bots are always left out. */
class Traffic
{
    public const TIMEZONE = 'Europe/Madrid';

    public const PERIODS = ['1' => 'Today', '7' => '7 days', '30' => '30 days', '90' => '90 days', '365' => 'Year'];

    /** @param  array<string, mixed>|null  $filters */
    public static function days(?array $filters): int
    {
        $days = (string) ($filters['period'] ?? '30');

        return isset(self::PERIODS[$days]) ? (int) $days : 30;
    }

    public static function from(int $days): Carbon
    {
        return Carbon::today()->subDays($days - 1);
    }

    public static function visits(int $days): Builder
    {
        return Visit::guests()->where('day', '>=', self::from($days)->toDateString());
    }

    public static function visitors(Builder $query): int
    {
        return (int) $query->toBase()->selectRaw('COUNT(DISTINCT day || visitor) as n')->value('n');
    }

    public static function duration(int $seconds): string
    {
        return match (true) {
            $seconds < 60 => $seconds.' s',
            $seconds < 3600 => intdiv($seconds, 60).' min '.($seconds % 60).' s',
            default => intdiv($seconds, 3600).' h '.intdiv($seconds % 3600, 60).' min',
        };
    }
}
