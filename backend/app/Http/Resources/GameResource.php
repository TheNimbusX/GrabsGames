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
                'logo' => Media::url($this->publisher_logo),
            ] : null,
            'links' => array_filter([
                'steam' => $this->steam_url,
                'itch' => $this->itch_url,
                'discord' => $this->discord_url,
            ]),
            'logo' => Media::url($this->logo),
            'cover' => Media::url($this->cover),
            'heroImage' => Media::url($this->hero_image),
            'heroVideo' => Media::url($this->hero_video),
            'loops' => collect($this->loops ?? [])->map(fn ($l) => [
                'src' => Media::url($l['src'] ?? null),
                'poster' => Media::url($l['poster'] ?? null),
                'caption' => Locale::pick($l['caption'] ?? null),
            ])->filter(fn ($l) => $l['src'])->values(),
        ];

        if (! $this->full) {
            return $base;
        }

        return $base + [
            'description' => Locale::pick($this->description),
            'screenshots' => Media::urls($this->screenshots),
            'features' => collect($this->features ?? [])->map(fn ($f) => [
                'title' => Locale::pick($f['title'] ?? null),
                'text' => Locale::pick($f['text'] ?? null),
                'media' => Media::url($f['media'] ?? null),
            ])->values(),
            'highlightsTitle' => Locale::pick($this->highlights_title),
            'highlights' => collect($this->highlights ?? [])->map(fn ($h) => [
                'name' => Locale::pick($h['name'] ?? null),
                'note' => Locale::pick($h['note'] ?? null),
                'image' => Media::url($h['image'] ?? null),
            ])->values(),
            'facts' => collect($this->facts ?? [])->map(fn ($f) => [
                'label' => Locale::pick($f['label'] ?? null),
                'value' => Locale::pick($f['value'] ?? null),
            ])->values(),
            'presskit' => Media::url($this->presskit),
        ];
    }
}
