<?php

namespace App\Support;

use App\Models\Game;
use App\Models\SocialLink;

/**
 * Data and colours for the letters (resources/views/components/letter*).
 * The pictures are drawn by tools/mail_art.py and served from the site: a mail client loads them by full address.
 */
class Letter
{
    /** Same palettes as the site's data-theme="night" and data-theme="games". */
    private const THEMES = [
        'studio' => ['header' => 'studio', 'button' => 'night', 'accent' => '#d03791', 'accent2' => '#ffcf4d', 'onAccent' => '#fff8ea'],
        'night' => ['header' => 'night', 'button' => 'night', 'accent' => '#d03791', 'accent2' => '#ffcf4d', 'onAccent' => '#fff8ea'],
        'games' => ['header' => 'games', 'button' => 'games', 'accent' => '#ff6a3d', 'accent2' => '#ffcf74', 'onAccent' => '#22101f'],
    ];

    /** @return array{header: string, button: string, accent: string, accent2: string, onAccent: string} */
    public static function theme(?string $name): array
    {
        return self::THEMES[$name] ?? self::THEMES['studio'];
    }

    public static function site(string $path = ''): string
    {
        return config('site.frontend_url').Locale::prefix(Locale::normalize(app()->getLocale())).$path;
    }

    public static function art(string $file): string
    {
        return config('site.frontend_url').'/media/mail/'.$file;
    }

    /** Cards of the published games. A game without a drawn card (tools/mail_art.py) shows its cover. */
    public static function games(): array
    {
        return Game::published()->get()->map(fn (Game $game) => [
            'title' => $game->title,
            'url' => self::site('/games/'.$game->slug),
            'release' => Locale::pick($game->release_label),
            'genre' => Locale::pick($game->genre),
            'image' => in_array($game->slug, ['olympus-we-have-a-problem', 'olympus-games'], true)
                ? self::art("card-{$game->slug}.jpg")
                : ($game->cover ? config('site.frontend_url').Media::sized($game->cover, 640) : null),
        ])->all();
    }

    public static function socials(): array
    {
        return SocialLink::visible()->get()->map(fn (SocialLink $link) => [
            'name' => SocialLink::PLATFORMS[$link->platform] ?? $link->label,
            'url' => $link->url,
            'icon' => self::art('social-'.(isset(SocialLink::PLATFORMS[$link->platform]) ? $link->platform : 'other').'.png'),
        ])->all();
    }
}
