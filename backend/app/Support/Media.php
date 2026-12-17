<?php

namespace App\Support;

use Illuminate\Support\Str;

class Media
{
    /** Turn a stored path into a URL the frontend can load through its /storage proxy. */
    public static function url(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return '/storage/'.ltrim(str_replace('\\', '/', $path), '/');
    }

    /** @param  array<int, string>|null  $paths */
    public static function urls(?array $paths): array
    {
        return array_values(array_filter(array_map(fn ($p) => self::url($p), $paths ?? [])));
    }
}
