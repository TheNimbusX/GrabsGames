<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'tagline' => 'array',
            'summary' => 'array',
            'description' => 'array',
            'genre' => 'array',
            'release_label' => 'array',
            'screenshots' => 'array',
            'loops' => 'array',
            'scenes' => 'array',
            'features' => 'array',
            'highlights_title' => 'array',
            'highlights' => 'array',
            'facts' => 'array',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
