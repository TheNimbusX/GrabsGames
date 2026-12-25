<?php

namespace App\Http\Resources;

use App\Support\Locale;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Post */
class PostResource extends JsonResource
{
    public bool $full = false;

    public function full(): static
    {
        $this->full = true;

        return $this;
    }

    public function toArray(Request $request): array
    {
        $data = [
            'slug' => $this->slug,
            'title' => Locale::pick($this->title),
            'excerpt' => Locale::pick($this->excerpt),
            'cover' => Media::sized($this->cover, 960),
            'coverFull' => Media::url($this->cover),
            'publishedAt' => $this->published_at?->toIso8601String(),
            'updatedAt' => $this->updated_at?->toIso8601String(),
            'game' => $this->game ? ['slug' => $this->game->slug, 'title' => $this->game->title] : null,
        ];

        if ($this->full) {
            $data['body'] = Locale::pick($this->body);
        }

        return $data;
    }
}
