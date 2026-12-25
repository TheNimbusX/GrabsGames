<?php

namespace App\Support;

/** Just enough to name the browser and the system in the statistics. The string itself is never stored. */
class UserAgent
{
    private const BOTS = '/compatible;|bot|crawl|spider|slurp|preview|lighthouse|headless|phantom|puppeteer|playwright|selenium|pagespeed|curl|wget|python|java\/|go-http|okhttp|axios|node-fetch|httpclient|monitor|uptime|scan|facebookexternalhit|embedly|google-inspectiontool|Claude\//i';

    private const BROWSERS = [
        'TikTok' => '/musical_ly|BytedanceWebview|TikTok/i',
        'Instagram' => '/Instagram/i',
        'Facebook' => '/FBAN|FBAV/i',
        'Telegram' => '/Telegram/i',
        'Yandex' => '/YaBrowser|YaApp|YaSearch/i',
        'Edge' => '/Edg(e|A|iOS)?\//i',
        'Opera' => '/OPR\/|Opera|OPT\//i',
        'Samsung' => '/SamsungBrowser/i',
        'Vivaldi' => '/Vivaldi/i',
        'Firefox' => '/Firefox|FxiOS/i',
        'Chrome' => '/Chrome|CriOS/i',
        'Safari' => '/Safari|AppleWebKit/i',
    ];

    private const SYSTEMS = [
        'iPhone' => '/iPhone|iPod/i',
        'iPad' => '/iPad/i',
        'Android' => '/Android/i',
        'Windows' => '/Windows/i',
        'macOS' => '/Mac OS X|Macintosh/i',
        'ChromeOS' => '/CrOS/i',
        'Linux' => '/Linux|X11/i',
    ];

    public static function isBot(string $ua): bool
    {
        return $ua === '' || preg_match(self::BOTS, $ua) === 1;
    }

    public static function browser(string $ua): ?string
    {
        return self::first(self::BROWSERS, $ua);
    }

    public static function system(string $ua): ?string
    {
        return self::first(self::SYSTEMS, $ua);
    }

    /** @param  array<string, string>  $patterns */
    private static function first(array $patterns, string $ua): ?string
    {
        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $ua)) {
                return $name;
            }
        }

        return null;
    }
}
