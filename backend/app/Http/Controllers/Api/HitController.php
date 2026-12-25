<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageView;
use App\Support\DataCentre;
use App\Support\Geo;
use App\Support\OwnDevices;
use App\Support\UserAgent;
use App\Support\VisitRecorder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Counts visits without tracking cookies and without storing personal data: the IP address is used to look up
 * the city and the network in local databases and to build a daily hash, then it is dropped.
 * Bots, the studio's own devices and visitors who send Do Not Track or Global Privacy Control are not counted.
 */
class HitController extends Controller
{
    public function store(Request $request): Response
    {
        $ua = (string) $request->userAgent();
        if (UserAgent::isBot($ua) || $request->header('DNT') === '1' || $request->header('Sec-GPC') === '1' || OwnDevices::is($request)) {
            return response()->noContent();
        }

        $path = (string) $request->input('path', '');
        if (! str_starts_with($path, '/') || strlen($path) > 255 || str_starts_with($path, '/admin') || str_starts_with($path, '/api')) {
            return response()->noContent();
        }
        $path = Str::before($path, '?') ?: '/';

        $now = now();
        $visitor = $this->visitor($request->ip().'|'.$ua);

        match ($request->input('type', 'view')) {
            'leave' => VisitRecorder::leave($visitor, $path, (int) $request->input('seconds', 0), $now),
            'click' => VisitRecorder::click($visitor, $this->host((string) $request->input('to', '')), $now),
            'view' => VisitRecorder::view(new PageView([
                'day' => $now->toDateString(),
                'path' => $path,
                'referrer_host' => $this->referrerHost((string) $request->input('referrer', ''), $request->getHost()),
                'source' => Str::limit(Str::lower((string) $request->input('source', '')), 60, '') ?: null,
                'locale' => in_array($request->input('locale'), ['en', 'ru', 'es'], true) ? $request->input('locale') : null,
                'device' => $this->device((int) $request->input('w', 0)),
                'visitor' => $visitor,
            ]), Geo::lookup($request->ip()) + [
                'hosting' => DataCentre::of($request->ip()),
                'browser' => UserAgent::browser($ua),
                'os' => UserAgent::system($ua),
            ], $now),
            default => null,
        };

        return response()->noContent();
    }

    private function referrerHost(string $referrer, string $ownHost): ?string
    {
        $host = $this->host($referrer);

        return $host === '' || $host === preg_replace('/^www\./', '', Str::lower($ownHost)) ? null : $host;
    }

    private function host(string $url): string
    {
        $host = Str::lower((string) parse_url($url, PHP_URL_HOST));

        return Str::limit(preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', $host), 120, '');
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
