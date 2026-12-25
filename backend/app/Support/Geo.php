<?php

namespace App\Support;

use Illuminate\Support\Str;
use MaxMind\Db\Reader;
use Throwable;

/**
 * City and network lookup in local copies of DB-IP City Lite and ASN Lite (CC BY 4.0, https://db-ip.com).
 * Nothing is sent to anyone. The files are refreshed monthly by `php artisan geo:update`.
 */
class Geo
{
    /** @var array<string, ?Reader> */
    private static array $readers = [];

    /** @return array{country: ?string, region: ?string, city: ?string} */
    public static function lookup(?string $ip): array
    {
        $row = self::row(self::path(), $ip);
        $name = fn (mixed $part) => ($n = $part['names']['en'] ?? null) ? Str::limit($n, 80, '') : null;

        return [
            'country' => $row['country']['iso_code'] ?? null,
            'region' => $name($row['subdivisions'][0] ?? null),
            // "Barcelona (Gràcia)" -> "Barcelona": districts are too fine for statistics.
            'city' => ($city = $name($row['city'] ?? null)) ? trim(Str::before($city, ' (')) : null,
        ];
    }

    /** Who runs the network the address belongs to. @return array{number: ?int, name: ?string} */
    public static function network(?string $ip): array
    {
        $row = self::row(self::networkPath(), $ip);

        return [
            'number' => $row['autonomous_system_number'] ?? null,
            'name' => ($name = $row['autonomous_system_organization'] ?? null) ? Str::limit($name, 80, '') : null,
        ];
    }

    public static function path(): string
    {
        return config('site.geo_database');
    }

    public static function networkPath(): string
    {
        return config('site.network_database');
    }

    public static function forget(): void
    {
        self::$readers = [];
    }

    /** @return array<string, mixed> */
    private static function row(string $path, ?string $ip): array
    {
        if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return [];
        }

        try {
            $reader = self::$readers[$path] ??= is_file($path) ? new Reader($path) : null;
            $row = $reader?->get($ip);
        } catch (Throwable $e) {
            report($e);
        }

        return is_array($row ?? null) ? $row : [];
    }
}
