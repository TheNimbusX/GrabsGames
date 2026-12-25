<?php

namespace App\Jobs;

use App\Support\Locale;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

/**
 * Tells Bing, Yandex and the other IndexNow engines that pages have changed (https://www.indexnow.org).
 * Google does not take part: it reads the sitemap.
 */
class SubmitToIndexNow implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 300;

    /** @param  list<string>  $paths  paths without the language prefix, for example /games/olympus-games */
    public function __construct(public array $paths) {}

    /** Only the real site reports itself. */
    public static function report(array $paths): void
    {
        if (app()->isProduction() && config('site.indexnow_key')) {
            self::dispatch($paths)->afterCommit();
        }
    }

    public function handle(): void
    {
        $site = config('site.frontend_url');
        $key = config('site.indexnow_key');

        Http::timeout(20)->post('https://api.indexnow.org/indexnow', [
            'host' => parse_url($site, PHP_URL_HOST),
            'key' => $key,
            'keyLocation' => "$site/$key.txt",
            'urlList' => $this->urls($site),
        ])->throw();
    }

    /** @return list<string> */
    public function urls(string $site): array
    {
        $urls = [];
        foreach (array_unique($this->paths) as $path) {
            foreach (Locale::all() as $locale) {
                $urls[] = $site.(rtrim(Locale::prefix($locale).$path, '/') ?: '/');
            }
        }

        return $urls;
    }
}
