<?php

namespace App\Support;

use Illuminate\Support\Str;
use MaxMind\Db\Reader;
use Throwable;

/**
 * City lookup in a local copy of DB-IP City Lite (CC BY 4.0, https://db-ip.com).
 * Nothing is sent to anyone. The file is refreshed monthly by `php artisan geo:update`.
 */
class Geo
{
    private static ?Reader $reader = null;

    /** @return array{country: ?string, region: ?string, city: ?string} */
    public static function lookup(?string $ip): array
    {
        $none = ['country' => null, 'region' => null, 'city' => null];
        if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $none;
        }

        try {
            $reader = self::$reader ??= is_file(self::path()) ? new Reader(self::path()) : null;
            $row = $reader?->get($ip);
        } catch (Throwable $e) {
            report($e);

            return $none;
        }
        if (! is_array($row)) {
            return $none;
        }

        $name = fn (mixed $part) => ($n = $part['names']['en'] ?? null) ? Str::limit($n, 80, '') : null;

        return [
            'country' => $row['country']['iso_code'] ?? null,
            'region' => $name($row['subdivisions'][0] ?? null),
            // "Barcelona (Gràcia)" -> "Barcelona": districts are too fine for statistics.
            'city' => ($city = $name($row['city'] ?? null)) ? trim(Str::before($city, ' (')) : null,
        ];
    }

    public static function path(): string
    {
        return config('site.geo_database');
    }

    public static function forget(): void
    {
        self::$reader = null;
    }
}
