<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Counts a page view without cookies and without storing personal data.
 * Bots and visitors who send Do Not Track or Global Privacy Control are not counted.
 */
class HitController extends Controller
{
    private const BOTS = '/bot|crawl|spider|slurp|preview|lighthouse|headless|pagespeed|curl|wget|python|httpclient|monitor|uptime/i';

    public function store(Request $request): Response
    {
        $ua = (string) $request->userAgent();
        if ($ua === '' || preg_match(self::BOTS, $ua) || $request->header('DNT') === '1' || $request->header('Sec-GPC') === '1') {
            return response()->noContent();
        }

        $path = (string) $request->input('path', '');
        if (! str_starts_with($path, '/') || strlen($path) > 255 || str_starts_with($path, '/admin') || str_starts_with($path, '/api')) {
            return response()->noContent();
        }
        $path = Str::before($path, '?') ?: '/';

        PageView::create([
            'day' => now()->toDateString(),
            'path' => $path,
            'referrer_host' => $this->referrerHost((string) $request->input('referrer', ''), $request->getHost()),
            'source' => Str::limit(Str::lower((string) $request->input('source', '')), 60, '') ?: null,
            'locale' => in_array($request->input('locale'), ['en', 'ru', 'es'], true) ? $request->input('locale') : null,
            'device' => $this->device((int) $request->input('w', 0)),
            'visitor' => $this->visitor($request->ip().'|'.$ua),
        ]);

        return response()->noContent();
    }

    private function referrerHost(string $referrer, string $ownHost): ?string
    {
        $host = Str::lower((string) parse_url($referrer, PHP_URL_HOST));
        $host = preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', $host);
        if ($host === '' || $host === preg_replace('/^www\./', '', Str::lower($ownHost))) {
            return null;
        }

        return Str::limit($host, 120, '');
    }

    private function device(int $width): ?string
    {
        return match (true) {
            $width <= 0 => null,
            $width < 768 => 'mobile',
            $width < 1100 => 'tablet',
            default => 'desktop',
        };
    }

    /** Daily-salted hash: counts unique visitors per day, but cannot link days together or be reversed. */
    private function visitor(string $fingerprint): string
    {
        $salt = Cache::remember('hits:salt:'.now()->toDateString(), now()->addDays(2), fn () => Str::random(32));

        return substr(hash('sha256', $salt.'|'.$fingerprint), 0, 16);
    }
}
