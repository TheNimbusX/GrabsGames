<?php

namespace App\Support;

class Locale
{
    /** @return list<string> */
    public static function all(): array
    {
        return config('site.locales');
    }

    public static function normalize(?string $locale): string
    {
        $locale = strtolower(substr((string) $locale, 0, 2));

        return in_array($locale, self::all(), true) ? $locale : config('site.default_locale');
    }

    /** Pick a value from a {en,ru,es} map, falling back to English, then to any non-empty value. */
    public static function pick(mixed $value, ?string $locale = null): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        $locale ??= app()->getLocale();
        foreach ([$locale, config('site.default_locale')] as $key) {
            if (isset($value[$key]) && $value[$key] !== '' && $value[$key] !== null) {
                return $value[$key];
            }
        }

        foreach ($value as $item) {
            if ($item !== '' && $item !== null) {
                return $item;
            }
        }

        return null;
    }

    /** Frontend path prefix for a locale: '' for the default one, '/ru' otherwise. */
    public static function prefix(string $locale): string
    {
        return $locale === config('site.default_locale') ? '' : '/'.$locale;
    }
}
