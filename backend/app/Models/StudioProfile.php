<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudioProfile extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'hero_title' => 'array',
            'hero_text' => 'array',
            'founder_role' => 'array',
            'founder_bio' => 'array',
            'founder_facts' => 'array',
            'ticker' => 'array',
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate(['id' => 1]);
    }
}
