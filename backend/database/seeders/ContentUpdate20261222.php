<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

/**
 * 22.12.2026: six animated Olympus Games scenes (Marketing/Press/Motion). Fills only the scenes field,
 * and only while it is empty, so later edits in the admin stay.
 * Server: php artisan db:seed --class=ContentUpdate20261222 --force
 */
class ContentUpdate20261222 extends Seeder
{
    private const SCENES = [
        'last-sheep' => ['Sorry, this sheep is taken.', 'Извини, эта овца занята.', 'Lo siento, esta oveja está ocupada.'],
        'thunder-run' => ['Zeus missed. Almost.', 'Зевс промахнулся. Почти.', 'Zeus ha fallado. Casi.'],
        'big-olive' => ["Relax, it's just an olive.", 'Спокойно, это просто оливка.', 'Tranquilo, solo es una aceituna.'],
        'air-mail' => ['Express delivery. Not insured.', 'Срочная доставка. Без страховки.', 'Envío urgente. Sin seguro.'],
        'last-ferry' => ['Charon is counting. Someone is extra.', 'Харон пересчитал. Кто-то лишний.', 'Caronte ha contado. Sobra alguien.'],
        'photo-finish' => ['And the winner is... wait, what?', 'И побеждает... стоп, кто?', 'Y gana... espera, ¿quién?'],
    ];

    public function run(): void
    {
        $game = Game::where('slug', 'olympus-games')->first();
        if (! $game || $game->scenes) {
            return;
        }

        $dir = 'games/olympus-games/scenes';
        $game->update(['scenes' => collect(self::SCENES)->map(fn (array $c, string $name) => [
            'src' => "$dir/$name.mp4",
            'src_small' => "$dir/$name-small.mp4",
            'poster' => "$dir/$name.webp",
            'caption' => ['en' => $c[0], 'ru' => $c[1], 'es' => $c[2]],
        ])->values()->all()]);
    }
}
