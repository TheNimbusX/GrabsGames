<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

/**
 * 19.12.2026: the Olympus Games trailer "Photo Finish".
 * Server: php artisan db:seed --class=ContentUpdate20261219 --force
 */
class ContentUpdate20261219 extends Seeder
{
    public function run(): void
    {
        Game::where('slug', 'olympus-games')->update([
            'trailer' => 'games/olympus-games/trailer/photo-finish.mp4',
            'trailer_poster' => 'games/olympus-games/trailer/poster.webp',
        ]);
    }
}
