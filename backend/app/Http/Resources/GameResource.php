<?php

namespace App\Http\Resources;

use App\Support\Locale;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Game */
class GameResource extends JsonResource
{
    public bool $full = false;

    private static function isVideo(?string $path): bool
    {
        return $path !== null && preg_match('/\.(mp4|webm)$/i', $path) === 1;
    }

    /** Search texts may mention {release}, so the date lives in one place. */
    private function withRelease(?array $text): ?string
    {
        $value = Locale::pick($text);

        return $value === null ? null : str_replace('{release}', (string) Locale::pick($this->release_label), $value);
    }

    public function full(): static
    {
        $this->full = true;

        return $this;
    }

    public function toArray(Request $request): array
    {
        $base = [
            'slug' => $this->slug,
            'title' => $this->title,
            'theme' => $this->theme,
            'tagline' => Locale::pick($this->tagline),
            'summary' => Locale::pick($this->summary),
            'genre' => Locale::pick($this->genre),
            'release' => Locale::pick($this->release_label),
            'platforms' => $this->platforms,
            'publisher' => $this->publisher ? [
                'name' => $this->publisher,
                'url' => $this->publisher_url,
                'logo' => Media::sized($this->publisher_logo, 320),
            ] : null,
            'links' => array_filter([
                'steam' => $this->steam_url,
                'itch' => $this->itch_url,
                'discord' => $this->discord_url,
            ]),
            'logo' => Media::url($this->logo),
            // Light copies for small places: hero chips, cards, posters.
            'logoSmall' => Media::sized($this->logo, 320),
            'logoMedium' => Media::sized($this->logo, 960),
            'cover' => Media::url($this->cover),
            'coverMedium' => Media::sized($this->cover, 960),
            'heroImage' => Media::url($this->hero_image),
            'heroVideo' => Media::url($this->hero_video),
            'trailer' => $this->trailer ? [
                'src' => Media::url($this->trailer),
                'poster' => Media::sized($this->trailer_poster, 1280),
                'uploadedAt' => Media::modifiedAt($this->trailer),
            ] : null,
            'loops' => collect($this->loops ?? [])->map(fn ($l) => [
                'src' => Media::url($l['src'] ?? null),
                'poster' => Media::sized($l['poster'] ?? null, 960),
                'caption' => Locale::pick($l['caption'] ?? null),
            ])->filter(fn ($l) => $l['src'])->values(),
            'scenes' => collect($this->scenes ?? [])->map(fn ($s) => [
                'src' => Media::url($s['src'] ?? null),
                'srcSmall' => Media::url($s['src_small'] ?? null),
                'poster' => Media::sized($s['poster'] ?? null, 1280),
                'posterSmall' => Media::sized($s['poster'] ?? null, 640),
                'thumb' => Media::sized($s['poster'] ?? null, 320),
                'caption' => Locale::pick($s['caption'] ?? null),
            ])->filter(fn ($s) => $s['src'])->values(),
        ];

        if (! $this->full) {
            return $base;
        }

        return $base + [
            'description' => Locale::pick($this->description),
            'logoLarge' => Media::sized($this->logo, 1280),
            'screenshots' => Media::urls($this->screenshots),
            'screenshotThumbs' => array_values(array_map(fn ($p) => Media::sized($p, 640), $this->screenshots ?? [])),
            'features' => collect($this->features ?? [])->map(fn ($f) => [
                'title' => Locale::pick($f['title'] ?? null),
                'text' => Locale::pick($f['text'] ?? null),
                'media' => self::isVideo($f['media'] ?? null) ? Media::url($f['media']) : Media::sized($f['media'] ?? null, 960),
            ])->values(),
            'highlightsTitle' => Locale::pick($this->highlights_title),
            'highlights' => collect($this->highlights ?? [])->map(fn ($h) => [
                'name' => Locale::pick($h['name'] ?? null),
                'note' => Locale::pick($h['note'] ?? null),
                'image' => Media::sized($h['image'] ?? null, 640),
                'secret' => (bool) ($h['secret'] ?? false),
            ])->values(),
            'facts' => collect($this->facts ?? [])->map(fn ($f) => [
                'label' => Locale::pick($f['label'] ?? null),
                'value' => Locale::pick($f['value'] ?? null),
            ])->values(),
            'presskit' => Media::url($this->presskit),
            'seoTitle' => $this->withRelease($this->seo_title),
            'seoDescription' => $this->withRelease($this->seo_description),
            'faq' => collect($this->faq ?? [])->map(fn ($f) => [
                'question' => $this->withRelease($f['question'] ?? null),
                'answer' => $this->withRelease($f['answer'] ?? null),
            ])->filter(fn ($f) => $f['question'] && $f['answer'])->values(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
        ];
    }
}
