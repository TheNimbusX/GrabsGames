<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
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

    /**
     * URL of a smaller WebP copy (see ImageController). Static design files under / are returned as they are.
     */
    public static function sized(?string $path, int $width): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return '/api/img/'.$width.'/'.ltrim(str_replace('\\', '/', $path), '/');
    }

    /** @param  array<int, string>|null  $paths */
    public static function urls(?array $paths): array
    {
        return array_values(array_filter(array_map(fn ($p) => self::url($p), $paths ?? [])));
    }

    /** When an uploaded file was last changed (search engines ask for the date of a video). */
    public static function modifiedAt(?string $path): ?string
    {
        $disk = Storage::disk('public');

        return $path && $disk->exists($path) ? Carbon::createFromTimestampUTC($disk->lastModified($path))->toIso8601String() : null;
    }
}
