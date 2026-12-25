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

    protected static function booted(): void
    {
        // The search consoles show a whole <meta> tag; keep just the code whichever way it was pasted.
        static::saving(function (self $profile) {
            foreach (['verify_google', 'verify_yandex', 'verify_bing'] as $field) {
                $value = trim((string) $profile->{$field});
                if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $value, $m)) {
                    $value = $m[1];
                }
                $profile->{$field} = $value === '' ? null : $value;
            }
        });
    }

    public static function current(): self
    {
        return self::query()->firstOrCreate(['id' => 1]);
    }
}
