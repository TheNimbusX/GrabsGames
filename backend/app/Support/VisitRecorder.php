<?php

namespace App\Support;

use App\Models\PageView;
use App\Models\Visit;
use Illuminate\Support\Carbon;

/** Writes page views and groups them into visits. */
class VisitRecorder
{
    private const GAP_MINUTES = 30;

    /** A page left open in a background tab should not look like an hour of reading. */
    private const MAX_SECONDS_PER_PAGE = 1800;

    private const MAX_CLICKS = 30;

    /** @param  array<string, mixed>  $about  place, hosting, browser, os */
    public static function view(PageView $view, array $about, Carbon $at, bool $own = false): Visit
    {
        $visit = self::current($view->visitor, $at);
        if ($visit) {
            $visit->update([
                'last_seen_at' => $at,
                'exit_path' => $view->path,
                'views' => $visit->views + 1,
                'locale' => $view->locale ?? $visit->locale,
                'is_own' => $visit->is_own || $own,
            ]);
        } else {
            $visit = Visit::create($about + [
                'visitor' => $view->visitor,
                'day' => $view->day,
                'started_at' => $at,
                'last_seen_at' => $at,
                'device' => $view->device,
                'locale' => $view->locale,
                'referrer_host' => $view->referrer_host,
                'source' => $view->source,
                'entry_path' => $view->path,
                'exit_path' => $view->path,
                'is_own' => $own,
            ]);
        }
        $view->visit()->associate($visit)->save();

        return $visit;
    }

    /** The browser says how long the page was on screen; sent again each time the tab is hidden. */
    public static function leave(string $visitor, string $path, int $seconds, Carbon $at): void
    {
        $visit = self::current($visitor, $at);
        $view = $visit?->pageViews()->where('path', $path)->reorder('id', 'desc')->first();
        if (! $view || $seconds <= $view->seconds) {
            return;
        }

        $view->update(['seconds' => min($seconds, self::MAX_SECONDS_PER_PAGE)]);
        $visit->update(['last_seen_at' => $at, 'seconds' => (int) $visit->pageViews()->sum('seconds')]);
    }

    /** A click on a link that leads away from the site (demo, Discord, publisher...). */
    public static function click(string $visitor, string $host, Carbon $at): void
    {
        $visit = self::current($visitor, $at);
        if (! $visit || $host === '' || count($visit->clicks ?? []) >= self::MAX_CLICKS) {
            return;
        }

        $visit->update(['last_seen_at' => $at, 'clicks' => [...($visit->clicks ?? []), $host]]);
    }

    private static function current(string $visitor, Carbon $at): ?Visit
    {
        return Visit::where('visitor', $visitor)
            ->where('last_seen_at', '>=', $at->copy()->subMinutes(self::GAP_MINUTES))
            ->orderByDesc('id')
            ->first();
    }
}
