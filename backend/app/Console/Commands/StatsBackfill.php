<?php

namespace App\Console\Commands;

use App\Models\PageView;
use App\Support\DataCentre;
use App\Support\Geo;
use App\Support\UserAgent;
use App\Support\VisitRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * One-off: groups page views counted before 25.12.2026 into visits and fills in the place and the browser
 * from the web server log (standard input, oldest first). Addresses are used in memory only.
 *
 *   zcat -f $(ls -tr /var/log/nginx/access.log*) | php artisan stats:backfill
 */
class StatsBackfill extends Command
{
    /** A network with at least this many requests to the admin panel is the studio's own. */
    private const OWN_REQUESTS = 5;

    protected $signature = 'stats:backfill {--dry-run : Only show what would be matched}';

    protected $description = 'Build visits for old page views, with places from the web server log';

    public function handle(): int
    {
        [$views, $matched, $own] = $this->rebuild(STDIN, (bool) $this->option('dry-run'));
        $this->info("Page views: $views, found in the log: $matched, the studio's own: $own");

        return self::SUCCESS;
    }

    /**
     * @param  resource  $log
     * @return array{0: int, 1: int, 2: int}
     */
    public function rebuild($log, bool $dryRun): array
    {
        [$hits, $own] = $this->readLog($log);
        $views = PageView::whereNull('visit_id')->orderBy('id')->get();
        $matched = $ownViews = 0;
        $known = [];

        foreach ($views as $view) {
            $at = Carbon::parse($view->created_at);
            $hit = $this->take($hits, $at->timestamp, $view->path);
            if ($hit) {
                $matched++;
                $known[$view->visitor] ??= $hit;
            }
            $hit ??= $known[$view->visitor] ?? null;
            $isOwn = $hit && isset($own[$hit['ip']]);
            $ownViews += (int) $isOwn;

            if (! $dryRun) {
                VisitRecorder::view($view, Geo::lookup($hit['ip'] ?? null) + [
                    'hosting' => DataCentre::of($hit['ip'] ?? null),
                    'browser' => $hit ? UserAgent::browser($hit['ua']) : null,
                    'os' => $hit ? UserAgent::system($hit['ua']) : null,
                ], $at, $isOwn);
            }
        }

        return [$views->count(), $matched, $ownViews];
    }

    /**
     * @param  resource  $stream
     * @return array{0: array<int, list<array{ip: string, ua: string, path: ?string}>>, 1: array<string, true>}
     */
    private function readLog($stream): array
    {
        $hits = $admin = [];
        while (($line = fgets($stream)) !== false) {
            if (! preg_match('~^(\S+) \S+ \S+ \[([^\]]+)\] "POST (\S+)[^"]*" \d+ \S+ "([^"]*)" "([^"]*)"~', $line, $m)) {
                continue;
            }
            [, $ip, $time, $url, $referrer, $ua] = $m;
            if (preg_match('~^/(admin|livewire)~', $url)) {
                $admin[$ip] = ($admin[$ip] ?? 0) + 1;
            } elseif (str_starts_with($url, '/api/hit') && ! UserAgent::isBot($ua)) {
                $second = Carbon::createFromFormat('d/M/Y:H:i:s O', $time)->timestamp;
                $hits[$second][] = ['ip' => $ip, 'ua' => $ua, 'path' => parse_url($referrer, PHP_URL_PATH) ?: null];
            }
        }

        return [$hits, array_fill_keys(array_keys(array_filter($admin, fn ($n) => $n >= self::OWN_REQUESTS)), true)];
    }

    /**
     * @param  array<int, list<array{ip: string, ua: string, path: ?string}>>  $hits
     * @return array{ip: string, ua: string, path: ?string}|null
     */
    private function take(array &$hits, int $second, string $path): ?array
    {
        // Same page first, then any request of that moment; the log is written up to a second later.
        foreach ([true, false] as $samePath) {
            foreach ([0, 1, -1] as $shift) {
                foreach ($hits[$second + $shift] ?? [] as $i => $hit) {
                    if (! $samePath || $hit['path'] === $path) {
                        unset($hits[$second + $shift][$i]);

                        return $hit;
                    }
                }
            }
        }

        return null;
    }
}
