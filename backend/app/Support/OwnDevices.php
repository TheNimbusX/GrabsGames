<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Cookie;

/**
 * Keeps the studio out of its own statistics. A browser that has opened the admin panel (or the
 * /api/ignore-me link) gets a cookie, and the network it was on is left out for a month, so phones on
 * the same Wi-Fi are covered too. The network is kept only as a keyed hash.
 */
class OwnDevices
{
    public const COOKIE = 'gg_own';

    private const NETWORK_DAYS = 30;

    public static function is(Request $request): bool
    {
        return $request->cookies->get(self::COOKIE) === '1' || Cache::has(self::networkKey($request->ip()));
    }

    public static function rememberNetwork(Request $request): void
    {
        Cache::put(self::networkKey($request->ip()), true, now()->addDays(self::NETWORK_DAYS));
    }

    public static function forgetNetwork(Request $request): void
    {
        Cache::forget(self::networkKey($request->ip()));
    }

    /** Browsers cap cookies at 400 days; every admin visit renews it. */
    public static function cookie(bool $own = true): Cookie
    {
        return Cookie::create(self::COOKIE, $own ? '1' : '', $own ? now()->addDays(400) : 1)
            ->withSecure(app()->isProduction())
            ->withHttpOnly(true)
            ->withSameSite('lax');
    }

    private static function networkKey(?string $ip): string
    {
        $ip = (string) $ip;
        // Home networks hand out many IPv6 addresses from one /64 block.
        if (str_contains($ip, ':') && ($packed = @inet_pton($ip)) !== false && strlen($packed) === 16) {
            $ip = bin2hex(substr($packed, 0, 8));
        }

        return 'own-network:'.substr(hash_hmac('sha256', $ip, (string) config('app.key')), 0, 32);
    }
}
