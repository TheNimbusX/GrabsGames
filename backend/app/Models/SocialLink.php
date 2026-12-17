<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    public const PLATFORMS = [
        'steam' => 'Steam',
        'itch' => 'itch.io',
        'discord' => 'Discord',
        'youtube' => 'YouTube',
        'tiktok' => 'TikTok',
        'instagram' => 'Instagram',
        'x' => 'X',
        'reddit' => 'Reddit',
        'telegram' => 'Telegram',
        'bluesky' => 'Bluesky',
        'other' => 'Other',
    ];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true)->orderBy('sort');
    }
}
