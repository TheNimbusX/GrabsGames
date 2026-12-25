<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visit extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'day' => 'date',
            'started_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'clicks' => 'array',
            'is_own' => 'boolean',
        ];
    }

    /** Everyone except the studio itself. */
    public function scopeGuests(Builder $query): Builder
    {
        return $query->where('is_own', false);
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class)->orderBy('id');
    }

    public function countryName(): ?string
    {
        return self::nameOfCountry($this->country);
    }

    public static function nameOfCountry(?string $code): ?string
    {
        if (! $code) {
            return null;
        }

        return (extension_loaded('intl') ? \Locale::getDisplayRegion('-'.$code, 'en') : null) ?: $code;
    }

    /** "Barcelona, Catalonia, Spain", without repeats such as "Madrid, Madrid". */
    public function place(): ?string
    {
        $parts = array_values(array_unique(array_filter([$this->city, $this->region, $this->countryName()])));

        return $parts ? implode(', ', $parts) : null;
    }

    public function from(): ?string
    {
        return $this->source ?: $this->referrer_host;
    }
}
