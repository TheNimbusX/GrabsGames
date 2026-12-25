<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

/**
 * 25.12.2026: titles, descriptions and questions for search engines. Fills only empty fields, so later edits
 * in the admin stay. {release} is replaced with the release label of the game.
 * Server: php artisan db:seed --class=ContentUpdate20261225 --force
 */
class ContentUpdate20261225 extends Seeder
{
    public function run(): void
    {
        foreach ($this->texts() as $slug => $fields) {
            $game = Game::where('slug', $slug)->first();
            $game?->update(array_filter($fields, fn (string $key) => blank($game->{$key}), ARRAY_FILTER_USE_KEY));
        }
    }

    private function texts(): array
    {
        $t = fn (string $en, string $ru, string $es) => compact('en', 'ru', 'es');
        $qa = fn (array $q, array $a) => ['question' => $t(...$q), 'answer' => $t(...$a)];

        return [
            'olympus-we-have-a-problem' => [
                'seo_title' => $t(
                    'Olympus, We Have A Problem: roguelite tower defense for PC',
                    'Olympus, We Have A Problem: roguelite tower defense для ПК',
                    'Olympus, We Have A Problem: tower defense roguelite para PC',
                ),
                'seo_description' => $t(
                    'Pixel-art roguelite tower defense about Greek gods. Place Zeus, Poseidon and the rest against a horde of titans. Free demo. Release: {release}.',
                    'Пиксельный roguelite tower defense про греческих богов. Расставляй Зевса, Посейдона и остальных против орды титанов. Есть бесплатное демо. Релиз: {release}.',
                    'Tower defense roguelite en pixel art sobre dioses griegos. Coloca a Zeus, Poseidón y los demás contra una horda de titanes. Demo gratis. Lanzamiento: {release}.',
                ),
                'faq' => [
                    $qa(['When does the game come out?', 'Когда выйдет игра?', '¿Cuándo sale el juego?'],
                        ['Release: {release}, on PC through Steam.', 'Релиз: {release}, на ПК в Steam.', 'Lanzamiento: {release}, en PC a través de Steam.']),
                    $qa(['Can I play it now?', 'Можно поиграть уже сейчас?', '¿Se puede jugar ya?'],
                        ['Yes. There is a free demo on itch.io.', 'Да. На itch.io есть бесплатное демо.', 'Sí. Hay una demo gratis en itch.io.']),
                    $qa(['What kind of game is it?', 'Что это за игра?', '¿Qué tipo de juego es?'],
                        ['A tower defense with roguelite progress. The gods are your towers: you level them up, merge two of them into a hybrid and fight off the horde. Every run makes the next one stronger.',
                            'Tower defense с прогрессом как в roguelite. Боги здесь вместо башен: их можно прокачивать и сливать по двое в гибриды, чтобы сдержать орду. Каждый забег делает следующий сильнее.',
                            'Un tower defense con progreso roguelite. Los dioses son tus torres: súbelos de nivel, fusiona dos en un híbrido y frena a la horda. Cada partida hace más fuerte la siguiente.']),
                    $qa(['Which gods can I play with?', 'Какие боги есть в игре?', '¿Qué dioses hay en el juego?'],
                        ['Zeus, Poseidon, Artemis, Hephaestus, Demeter, Hades, Athena and Ares.',
                            'Зевс, Посейдон, Артемида, Гефест, Деметра, Аид, Афина и Арес.',
                            'Zeus, Poseidón, Artemisa, Hefesto, Deméter, Hades, Atenea y Ares.']),
                    $qa(['Who makes it?', 'Кто делает игру?', '¿Quién lo hace?'],
                        ["Grab's Games, an indie studio from Barcelona. The publisher is Forklift Interactive.",
                            "Grab's Games, инди-студия из Барселоны. Издатель: Forklift Interactive.",
                            "Grab's Games, un estudio indie de Barcelona. La editora es Forklift Interactive."]),
                ],
            ],
            'olympus-games' => [
                'seo_title' => $t(
                    'Olympus Games: voxel party game for up to 16 players on PC',
                    'Olympus Games: воксельная пати-игра до 16 игроков на ПК',
                    'Olympus Games: party game de vóxeles para 16 jugadores en PC',
                ),
                'seo_description' => $t(
                    'Voxel party game for PC hosted by the bored gods of Olympus. Twenty disciplines, online for up to 16 players and a solo mode. Release: {release}.',
                    'Воксельная пати-игра для ПК, которую ведут заскучавшие боги Олимпа. Двадцать дисциплин, онлайн до 16 игроков и одиночный режим. Релиз: {release}.',
                    'Party game de vóxeles para PC presentado por los aburridos dioses del Olimpo. Veinte pruebas, online para 16 jugadores y modo en solitario. Lanzamiento: {release}.',
                ),
                'faq' => [
                    $qa(['When does the game come out?', 'Когда выйдет игра?', '¿Cuándo sale el juego?'],
                        ['Release: {release}, on PC through Steam.', 'Релиз: {release}, на ПК в Steam.', 'Lanzamiento: {release}, en PC a través de Steam.']),
                    $qa(['How many people can play together?', 'Сколько человек могут играть вместе?', '¿Cuántas personas pueden jugar juntas?'],
                        ['Up to 16 players online.', 'До 16 игроков онлайн.', 'Hasta 16 jugadores online.']),
                    $qa(['Can I play alone?', 'Можно играть одному?', '¿Se puede jugar en solitario?'],
                        ['Yes, there is a solo mode.', 'Да, есть одиночный режим.', 'Sí, hay un modo en solitario.']),
                    $qa(['How many disciplines are there?', 'Сколько в игре дисциплин?', '¿Cuántas pruebas hay?'],
                        ['Twenty at launch, and each one has its own host from Olympus.',
                            'Двадцать на релизе, и у каждой свой ведущий с Олимпа.',
                            'Veinte de lanzamiento, y cada una tiene su propio presentador del Olimpo.']),
                    $qa(['Who makes it?', 'Кто делает игру?', '¿Quién lo hace?'],
                        ["Grab's Games, an indie studio from Barcelona.", "Grab's Games, инди-студия из Барселоны.", "Grab's Games, un estudio indie de Barcelona."]),
                ],
            ],
        ];
    }
}
