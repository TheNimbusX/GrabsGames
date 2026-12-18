<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Post;
use App\Models\SocialLink;
use App\Models\StudioProfile;
use Illuminate\Database\Seeder;

/**
 * Starting content of the site. Everything here can be edited in the admin panel,
 * so the seeder only fills empty tables and never overwrites the owner's edits.
 */
class SiteSeeder extends Seeder
{
    private static function t(string $en, string $ru, string $es): array
    {
        return ['en' => $en, 'ru' => $ru, 'es' => $es];
    }

    public function run(): void
    {
        $this->profile();
        $this->socials();
        $owhap = $this->owhap();
        $og = $this->olympusGames();
        $this->posts($owhap, $og);
    }

    private function profile(): void
    {
        $profile = StudioProfile::current();
        if ($profile->founder_name) {
            return;
        }

        $profile->fill([
            'hero_title' => self::t("Grab's Games\nIndie games about Greek gods", "Grab's Games\nИнди-игры про греческих богов", "Grab's Games\nJuegos indie sobre dioses griegos"),
            'hero_text' => self::t(
                "Grab's Games is Denis Grab's indie studio. We make PC games about Greek myths: a tower defense against hordes of titans and a party game hosted by the gods.",
                'Grab\'s Games: инди-студия Дениса Граба. Делаем игры для ПК по греческим мифам: tower defense против орд титанов и пати-игру, которую ведут боги.',
                "Grab's Games es el estudio indie de Denis Grab. Hacemos juegos para PC sobre mitos griegos: un tower defense contra hordas de titanes y un party game presentado por los dioses.",
            ),
            'founder_name' => 'Denis Grab',
            'founder_role' => self::t('Founder, game developer', 'Основатель, разработчик игр', 'Fundador, desarrollador de juegos'),
            'founder_bio' => self::t(
                "Hi, I'm Denis. Three years ago I opened Unity to make one small game and never closed it again. Grab's Games is me plus a few freelance artists and composers I love working with.\n\n"
                ."I make the games I want to play myself: loud, a bit silly, with myths that fight back. Olympus, We Have A Problem started as an experiment with a thousand enemies on screen and grew into a full roguelite with a publisher behind it. Olympus Games is its bright opposite: a party game where the bored gods of Olympus hold their own Games for cube people.\n\n"
                ."I write the code, design the systems, draw a lot of the pixels and write music. Players, press and publishers: write to me, I read every message.",
                "Привет, я Денис. Три года назад я открыл Unity, чтобы сделать одну маленькую игру, и так его и не закрыл. Grab's Games: это я и несколько художников и композиторов на фрилансе, с которыми я обожаю работать.\n\n"
                .'Я делаю игры, в которые хочу играть сам: громкие, немного дурацкие, с мифами, которые дают сдачи. Olympus, We Have A Problem начиналась как эксперимент с тысячей врагов на экране и выросла в полноценный roguelite с издателем. Olympus Games: её яркая противоположность, пати-игра, где заскучавшие боги Олимпа устраивают свои Игры для кубических людей.'."\n\n"
                .'Я пишу код, придумываю системы, рисую много пикселей и пишу музыку. Игроки, пресса и издатели: пишите, я читаю каждое сообщение.',
                "Hola, soy Denis. Hace tres años abrí Unity para hacer un juego pequeño y ya no lo cerré. Grab's Games soy yo y algunos artistas y compositores freelance con los que me encanta trabajar.\n\n"
                ."Hago los juegos a los que quiero jugar: ruidosos, un poco locos, con mitos que devuelven el golpe. Olympus, We Have A Problem empezó como un experimento con mil enemigos en pantalla y creció hasta ser un roguelite completo con editora. Olympus Games es su opuesto luminoso: un party game donde los aburridos dioses del Olimpo organizan sus propios Juegos para gente de cubos.\n\n"
                .'Escribo el código, diseño los sistemas, dibujo muchos píxeles y compongo música. Jugadores, prensa y editoras: escribidme, leo todos los mensajes.',
            ),
            'founder_photo' => 'studio/founder.webp',
            'founder_facts' => [
                ['value' => self::t('3 years', '3 года', '3 años'), 'label' => self::t('in game development', 'в геймдеве', 'haciendo juegos')],
                ['value' => self::t('2 games', '2 игры', '2 juegos'), 'label' => self::t('coming in 2027', 'выходят в 2027', 'llegan en 2027')],
            ],
            'ticker' => [
                self::t('Olympus, We Have A Problem: February 2027', 'Olympus, We Have A Problem: февраль 2027', 'Olympus, We Have A Problem: febrero 2027'),
                self::t('Olympus Games: Q1 2027', 'Olympus Games: I квартал 2027', 'Olympus Games: primer trimestre de 2027'),
                self::t('8 gods vs tens of thousands of titans', '8 богов против десятков тысяч титанов', '8 dioses contra decenas de miles de titanes'),
                self::t('20 disciplines, up to 16 players online', '20 дисциплин, до 16 игроков онлайн', '20 pruebas, hasta 16 jugadores online'),
                self::t('Free demo on itch.io', 'Бесплатное демо на itch.io', 'Demo gratis en itch.io'),
                self::t('Made in Unity by a tiny team', 'Сделано на Unity крошечной командой', 'Hecho en Unity por un equipo diminuto'),
            ],
        ])->save();
    }

    private function socials(): void
    {
        if (SocialLink::exists()) {
            return;
        }

        $links = [
            ['discord', 'Discord', 'https://discord.gg/Cn5QNfeXd'],
            ['itch', 'itch.io', 'https://grabsgames.itch.io/defense-of-olympus'],
            ['tiktok', '@defense.of.olympu', 'https://www.tiktok.com/@defense.of.olympu'],
            ['instagram', '@defenseofolympus', 'https://www.instagram.com/defenseofolympus/'],
            ['x', '@defenseofolympu', 'https://x.com/defenseofolympu'],
            ['reddit', 'u/DefenseOfOlympus', 'https://www.reddit.com/user/DefenseOfOlympus/'],
        ];
        foreach ($links as $i => [$platform, $label, $url]) {
            SocialLink::create(['platform' => $platform, 'label' => $label, 'url' => $url, 'sort' => $i]);
        }
    }

    private function owhap(): Game
    {
        $dir = 'games/owhap';

        return Game::firstOrCreate(['slug' => 'olympus-we-have-a-problem'], [
            'title' => 'Olympus, We Have A Problem',
            'theme' => 'night',
            'sort' => 0,
            'tagline' => self::t(
                'Kronos is back, and he brought a horde. Put the gods on the field and hold Olympus.',
                'Кронос вернулся, и не один, а с ордой. Расставь богов и удержи Олимп.',
                'Cronos ha vuelto y no viene solo: trae una horda. Pon a los dioses en el campo y defiende el Olimpo.',
            ),
            'summary' => self::t(
                'The titans are marching on Olympus, tens of thousands strong. Place the gods, merge them into hybrids and watch Zeus, Poseidon and the rest tear through the horde. A pixel-art roguelite tower defense where every run makes the next one stronger.',
                'Титаны идут на Олимп десятками тысяч. Расставляй богов, сливай их в гибриды и смотри, как Зевс, Посейдон и остальные сметают орду. Пиксельный roguelite tower defense, где каждый забег делает следующий сильнее.',
                'Los titanes marchan sobre el Olimpo, decenas de miles. Coloca a los dioses, fusiónalos en híbridos y mira cómo Zeus, Poseidón y los demás arrasan la horda. Un tower defense roguelite en pixel art donde cada partida hace más fuerte la siguiente.',
            ),
            'description' => self::t(
                "Kronos has broken free, and his titans are climbing the mountain in hordes so big they cover the map. You are the will of Olympus: put the gods on the battlefield and let their power do the rest.",
                'Кронос вырвался на свободу, и его титаны лезут на гору ордами, которые закрывают всю карту. Ты воля Олимпа: расставь богов на поле, а их сила сделает остальное.',
                'Cronos se ha liberado y sus titanes suben la montaña en hordas tan grandes que cubren el mapa. Eres la voluntad del Olimpo: pon a los dioses en el campo de batalla y deja que su poder haga el resto.',
            ),
            'genre' => self::t('Roguelite tower defense', 'Roguelite tower defense', 'Tower defense roguelite'),
            'release_label' => self::t('February 2027', 'Февраль 2027', 'Febrero 2027'),
            'platforms' => 'PC (Steam)',
            'publisher' => 'Forklift Interactive',
            'publisher_url' => 'https://forklift.gg',
            'publisher_logo' => 'publishers/forklift.webp',
            'steam_url' => null,
            'itch_url' => 'https://grabsgames.itch.io/defense-of-olympus',
            'discord_url' => 'https://discord.gg/Cn5QNfeXd',
            'logo' => "$dir/logo.png",
            'cover' => "$dir/cover.webp",
            'hero_image' => "$dir/hero.webp",
            'hero_video' => "$dir/video/horde.mp4",
            'screenshots' => array_map(fn ($i) => sprintf('%s/shots/%02d.webp', $dir, $i), range(1, 12)),
            'loops' => [
                ['src' => "$dir/video/wrath-zeus.mp4", 'poster' => "$dir/video/wrath-zeus-poster.webp", 'caption' => self::t('Wrath of Zeus', 'Гнев Зевса', 'La ira de Zeus')],
                ['src' => "$dir/video/wrath-poseidon.mp4", 'poster' => "$dir/video/wrath-poseidon-poster.webp", 'caption' => self::t('Ketos bites the wettest crowd', 'Кетос кусает самую мокрую толпу', 'Ketos muerde a la multitud más mojada')],
                ['src' => "$dir/video/kronos.mp4", 'poster' => "$dir/video/kronos-poster.webp", 'caption' => self::t('Kronos at the summit', 'Кронос на вершине', 'Cronos en la cima')],
            ],
            'features' => [
                [
                    'title' => self::t('Hordes by the thousand', 'Орды тысячами', 'Hordas por miles'),
                    'text' => self::t(
                        'Lightning chains through crowds, waves wash whole columns off the road, arrows rain on everything that moves. The bigger the horde, the better it burns.',
                        'Молния бьёт по толпе цепью, волна смывает с дороги целые колонны, стрелы сыплются на всё, что движется. Чем больше орда, тем ярче она горит.',
                        'El rayo salta en cadena entre la multitud, las olas barren columnas enteras del camino y llueven flechas sobre todo lo que se mueve. Cuanto más grande la horda, mejor arde.',
                    ),
                    'media' => "$dir/video/horde.mp4",
                ],
                [
                    'title' => self::t('Eight gods, endless combos', 'Восемь богов, бесконечные связки', 'Ocho dioses, combos sin fin'),
                    'text' => self::t(
                        'Zeus, Poseidon, Artemis, Hephaestus, Demeter, Hades, Athena and Ares are your towers. Level them up, merge two gods into a hybrid and unlock Ascensions. Finding the build that breaks the game is the point.',
                        'Зевс, Посейдон, Артемида, Гефест, Деметра, Аид, Афина и Арес: это твои башни. Повышай им уровень, сливай двух богов в гибрид, открывай Вознесения. Найти билд, который ломает игру, и есть смысл.',
                        'Zeus, Poseidón, Artemisa, Hefesto, Deméter, Hades, Atenea y Ares son tus torres. Súbelos de nivel, fusiona dos dioses en un híbrido y desbloquea Ascensiones. Encontrar la build que rompe el juego es la gracia.',
                    ),
                    'media' => "$dir/video/gods.mp4",
                ],
                [
                    'title' => self::t('Call down their wrath', 'Обрушь их гнев', 'Desata su ira'),
                    'text' => self::t(
                        'Every god has a power you cast by hand. Drag a line and bolts fall along it, call the sea serpent Ketos to bite the wettest crowd, drop a bronze anvil to dam the road.',
                        'У каждого бога есть сила, которую ты применяешь сам. Проведи линию, и вдоль неё упадут молнии; позови морского змея Кетоса, чтобы он укусил самую мокрую толпу; сбрось бронзовую наковальню, чтобы перегородить дорогу.',
                        'Cada dios tiene un poder que lanzas tú. Traza una línea y caerán rayos a lo largo de ella, llama a la serpiente marina Ketos para que muerda a la multitud más mojada, deja caer un yunque de bronce para cortar el camino.',
                    ),
                    'media' => "$dir/video/wrath-zeus.mp4",
                ],
                [
                    'title' => self::t('No two runs alike', 'Ни одного одинакового забега', 'Ninguna partida igual'),
                    'text' => self::t(
                        'Maze maps with rifts that open mid-battle, weather that turns each wave, Nectar gifts from the gods, artifacts, chests and golden blessings. Three acts, eight waves each, from the foothills to the summit.',
                        'Карты-лабиринты с разломами, которые открываются посреди боя, погода, которая меняет каждую волну, Нектар от богов, артефакты, сундуки и золотые благословения. Три акта по восемь волн, от подножия до вершины.',
                        'Mapas laberinto con grietas que se abren en plena batalla, clima que cambia cada oleada, regalos de Néctar de los dioses, artefactos, cofres y bendiciones doradas. Tres actos de ocho oleadas, del pie de la montaña a la cima.',
                    ),
                    'media' => "$dir/video/storm.mp4",
                ],
                [
                    'title' => self::t('Myths that fight back', 'Мифы, которые дают сдачи', 'Mitos que devuelven el golpe'),
                    'text' => self::t(
                        'The Hydra, Medusa, Atlas, Cerberus, and at the very top Kronos himself.',
                        'Гидра, Медуза, Атлас, Цербер, а на самой вершине сам Кронос.',
                        'La Hidra, Medusa, Atlas, Cerbero y, en lo más alto, el propio Cronos.',
                    ),
                    'media' => "$dir/video/kronos.mp4",
                ],
                [
                    'title' => self::t('A sky that grows with you', 'Небо, которое растёт вместе с тобой', 'Un cielo que crece contigo'),
                    'text' => self::t(
                        "Spend Stardust and Monster's Hearts on the Constellations. Every run lights new stars and makes the next run stronger. Beat Kronos once and the Wrath of the Titans opens: five levels of challenge for players who want more.",
                        'Трать звёздную пыль и Сердца чудовищ на Созвездия. Каждый забег зажигает новые звёзды и делает следующий сильнее. Победи Кроноса один раз, и откроется Гнев титанов: пять уровней сложности для тех, кому мало.',
                        'Gasta Polvo de estrellas y Corazones de monstruo en las Constelaciones. Cada partida enciende nuevas estrellas y hace más fuerte la siguiente. Vence a Cronos una vez y se abre la Ira de los Titanes: cinco niveles de desafío para quien quiera más.',
                    ),
                    'media' => "$dir/features/constellations.webp",
                ],
            ],
            'highlights_title' => self::t('Eight gods on your side', 'Восемь богов на твоей стороне', 'Ocho dioses de tu lado'),
            'highlights' => [
                ['name' => self::t('Zeus', 'Зевс', 'Zeus'), 'note' => self::t('Chain lightning', 'Цепная молния', 'Rayo en cadena')],
                ['name' => self::t('Poseidon', 'Посейдон', 'Poseidón'), 'note' => self::t('Waves and the serpent Ketos', 'Волны и змей Кетос', 'Olas y la serpiente Ketos')],
                ['name' => self::t('Artemis', 'Артемида', 'Artemisa'), 'note' => self::t('Falcon-dive arrows', 'Стрелы, пикирующие соколом', 'Flechas en picado de halcón')],
                ['name' => self::t('Hephaestus', 'Гефест', 'Hefesto'), 'note' => self::t('Fire and the bronze anvil', 'Огонь и бронзовая наковальня', 'Fuego y el yunque de bronce')],
                ['name' => self::t('Demeter', 'Деметра', 'Deméter'), 'note' => self::t('Roots, winter and spring', 'Корни, зима и весна', 'Raíces, invierno y primavera')],
                ['name' => self::t('Hades', 'Аид', 'Hades'), 'note' => self::t('The Hand of Hades', 'Длань Аида', 'La Mano de Hades')],
                ['name' => self::t('Athena', 'Афина', 'Atenea'), 'note' => self::t('Walls of holy breath', 'Стены святого дыхания', 'Muros de aliento sagrado')],
                ['name' => self::t('Ares', 'Арес', 'Ares'), 'note' => self::t('The Chariot of War', 'Колесница войны', 'El Carro de la Guerra')],
            ],
            'facts' => [
                ['label' => self::t('Genre', 'Жанр', 'Género'), 'value' => self::t('Roguelite tower defense, pixel art', 'Roguelite tower defense, пиксель-арт', 'Tower defense roguelite, pixel art')],
                ['label' => self::t('Release', 'Релиз', 'Lanzamiento'), 'value' => self::t('February 2027', 'Февраль 2027', 'Febrero 2027')],
                ['label' => self::t('Platform', 'Платформа', 'Plataforma'), 'value' => self::t('PC (Steam)', 'ПК (Steam)', 'PC (Steam)')],
                ['label' => self::t('Developer', 'Разработчик', 'Desarrollador'), 'value' => self::t("Grab's Games", "Grab's Games", "Grab's Games")],
                ['label' => self::t('Publisher', 'Издатель', 'Editora'), 'value' => self::t('Forklift Interactive', 'Forklift Interactive', 'Forklift Interactive')],
                ['label' => self::t('Demo', 'Демо', 'Demo'), 'value' => self::t('Free on itch.io', 'Бесплатно на itch.io', 'Gratis en itch.io')],
            ],
            'presskit' => "$dir/presskit.zip",
        ]);
    }

    private function olympusGames(): Game
    {
        $dir = 'games/olympus-games';
        $d = fn (string $key) => "$dir/disciplines/$key.webp";

        return Game::firstOrCreate(['slug' => 'olympus-games'], [
            'title' => 'Olympus Games',
            'theme' => 'games',
            'sort' => 1,
            'tagline' => self::t(
                'The gods of Olympus are bored. So now you compete.',
                'Боги Олимпа заскучали. Так что соревноваться будешь ты.',
                'Los dioses del Olimpo se aburren. Así que ahora compites tú.',
            ),
            'summary' => self::t(
                'A voxel party game for up to 16 players. Twenty wild disciplines hosted by the gods themselves, medals for every place, a podium for the best and a lot of shame for everyone else.',
                'Воксельная пати-игра до 16 игроков. Двадцать безумных дисциплин, которые ведут сами боги, медали за каждое место, подиум для лучших и много позора для остальных.',
                'Un party game de vóxeles para hasta 16 jugadores. Veinte pruebas locas presentadas por los propios dioses, medallas para cada puesto, un podio para los mejores y mucha vergüenza para el resto.',
            ),
            'description' => self::t(
                'The bored gods of Olympus hold their own Games for mortals. Cube people go through five disciplines in a row, each hosted by its god. Arenas break under your feet, places earn medals, and the evening ends with a podium. Nobody is out for the whole show: fall in one event and you are back for the next.',
                'Заскучавшие боги Олимпа устраивают свои Игры для смертных. Кубические человечки проходят пять дисциплин подряд, каждую ведёт свой бог. Арены рушатся под ногами, места приносят медали, а вечер заканчивается подиумом. Никто не вылетает из шоу целиком: упал в одной дисциплине, вернёшься в следующей.',
                'Los aburridos dioses del Olimpo organizan sus propios Juegos para mortales. La gente de cubos pasa cinco pruebas seguidas, cada una presentada por su dios. Las arenas se rompen bajo los pies, los puestos dan medallas y la noche termina en el podio. Nadie queda fuera del show: si caes en una prueba, vuelves en la siguiente.',
            ),
            'genre' => self::t('Party game', 'Пати-игра', 'Party game'),
            'release_label' => self::t('Q1 2027', 'I квартал 2027', 'Primer trimestre de 2027'),
            'platforms' => 'PC (Steam)',
            'publisher' => null,
            'logo' => "$dir/logo.png",
            'cover' => "$dir/cover.webp",
            'hero_image' => "$dir/hero.webp",
            'hero_video' => "$dir/video/menu.mp4",
            'screenshots' => array_map(fn ($i) => sprintf('%s/shots/%02d.webp', $dir, $i), range(1, 10)),
            'loops' => [
                ['src' => "$dir/video/bridge.mp4", 'poster' => "$dir/video/bridge-poster.webp", 'caption' => self::t('Glass Bridge', 'Стеклянный мост', 'Puente de cristal')],
                ['src' => "$dir/video/olive.mp4", 'poster' => "$dir/video/olive-poster.webp", 'caption' => self::t('The Big Olive', 'Большая оливка', 'La Gran Aceituna')],
                ['src' => "$dir/video/icarus.mp4", 'poster' => "$dir/video/icarus-poster.webp", 'caption' => self::t('Fall of Icarus', 'Падение Икара', 'La caída de Ícaro')],
            ],
            'features' => [
                [
                    'title' => self::t('Hosted by the gods', 'Ведут сами боги', 'Presentado por los dioses'),
                    'text' => self::t(
                        'Zeus, Hermes, Dionysus, Medusa, Ares and the rest run the show. Every discipline has its own giant host, and the host reacts to you personally.',
                        'Зевс, Гермес, Дионис, Медуза, Арес и остальные ведут шоу. У каждой дисциплины свой бог-великан, и он реагирует лично на тебя.',
                        'Zeus, Hermes, Dioniso, Medusa, Ares y compañía dirigen el show. Cada prueba tiene su anfitrión gigante, y reacciona a lo que haces tú.',
                    ),
                    'media' => "$dir/video/cheese.mp4",
                ],
                [
                    'title' => self::t('Twenty disciplines', 'Двадцать дисциплин', 'Veinte pruebas'),
                    'text' => self::t(
                        'Cheese floating in a sea of wine, a glass bridge, chariot races, the Cyclops\' sheep, football with a giant olive. Every Games mixes five different events.',
                        'Сыр, плывущий в море вина, стеклянный мост, гонки колесниц, овцы Циклопа, футбол гигантской оливкой. Каждые Игры собирают пять разных дисциплин.',
                        'Queso flotando en un mar de vino, un puente de cristal, carreras de carros, las ovejas del Cíclope, fútbol con una aceituna gigante. Cada edición de los Juegos mezcla cinco pruebas distintas.',
                    ),
                    'media' => "$dir/video/shootout.mp4",
                ],
                [
                    'title' => self::t('Up to 16 players online', 'До 16 игроков онлайн', 'Hasta 16 jugadores online'),
                    'text' => self::t(
                        'Medals instead of elimination. Places score points across the whole evening, the final counts double, and the podium remembers everyone.',
                        'Медали вместо вылета. Места дают очки за весь вечер, финал считается вдвойне, а подиум помнит всех.',
                        'Medallas en lugar de eliminación. Los puestos suman puntos durante toda la noche, la final cuenta doble y el podio se acuerda de todos.',
                    ),
                    'media' => "$dir/shots/09.webp",
                ],
                [
                    'title' => self::t('Your own mortal', 'Твой смертный', 'Tu propio mortal'),
                    'text' => self::t(
                        'Hermes signs you up for the Games right at his stall: pick the hair, face, skin and outfit of your cube hero and step into the arena. Zeus is already watching.',
                        'Гермес записывает тебя на Игры прямо у своей лавки: выбери кубическому герою причёску, лицо, кожу и наряд и выходи на арену. Зевс уже смотрит.',
                        'Hermes te inscribe en los Juegos en su propio puesto: elige el peinado, la cara, la piel y la ropa de tu héroe de cubos y sal a la arena. Zeus ya está mirando.',
                    ),
                    'media' => "$dir/features/signup.webp",
                ],
                [
                    'title' => self::t("Hermes' Shop", 'Лавка Гермеса', 'La tienda de Hermes'),
                    'text' => self::t(
                        'Hats, costumes made of lava, ice or cheese, and emotes for the podium. Everything is bought with gold you win in the Games. No real money, no loot boxes.',
                        'Шляпы, костюмы из лавы, льда или сыра и эмоции для подиума. Всё покупается за золото, выигранное в Играх. Без реальных денег и лутбоксов.',
                        'Sombreros, trajes de lava, hielo o queso y gestos para el podio. Todo se compra con oro ganado en los Juegos. Sin dinero real ni cajas de botín.',
                    ),
                    'media' => "$dir/features/shop.webp",
                ],
            ],
            'highlights_title' => self::t('A few of the disciplines', 'Несколько дисциплин', 'Algunas de las pruebas'),
            'highlights' => [
                ['name' => self::t('Cheese, Olives and Wine', 'Сыр, оливки и вино', 'Queso, aceitunas y vino'), 'note' => self::t('Dionysus', 'Дионис', 'Dioniso'), 'image' => $d('cheese')],
                ['name' => self::t('Gaze of Medusa', 'Взгляд Медузы', 'La mirada de Medusa'), 'note' => self::t('Medusa', 'Медуза', 'Medusa'), 'image' => $d('medusa')],
                ['name' => self::t('Storm of Zeus', 'Гроза Зевса', 'La tormenta de Zeus'), 'note' => self::t('Zeus', 'Зевс', 'Zeus'), 'image' => $d('storm')],
                ['name' => self::t('Race of Hermes', 'Гонка Гермеса', 'La carrera de Hermes'), 'note' => self::t('Hermes', 'Гермес', 'Hermes'), 'image' => $d('race')],
                ['name' => self::t('Chariots', 'Колесницы', 'Carros'), 'note' => self::t('Apollo', 'Аполлон', 'Apolo'), 'image' => $d('chariots')],
                ['name' => self::t('Glass Bridge', 'Стеклянный мост', 'Puente de cristal'), 'note' => self::t('Athena', 'Афина', 'Atenea'), 'image' => $d('bridge')],
                ['name' => self::t("Cyclops' Sheep", 'Овцы Циклопа', 'Las ovejas del Cíclope'), 'note' => self::t('Polyphemus', 'Полифем', 'Polifemo'), 'image' => $d('cyclops')],
                ['name' => self::t('The Big Olive', 'Большая оливка', 'La Gran Aceituna'), 'note' => self::t('Dionysus, team event', 'Дионис, командная', 'Dioniso, por equipos'), 'image' => $d('olive')],
                ['name' => self::t('Fall of Icarus', 'Падение Икара', 'La caída de Ícaro'), 'note' => self::t('Apollo', 'Аполлон', 'Apolo'), 'image' => $d('icarus')],
                ['name' => self::t('Towers', 'Башни', 'Torres'), 'note' => self::t('Hephaestus, team event', 'Гефест, командная', 'Hefesto, por equipos'), 'image' => $d('towers')],
                ['name' => self::t('Arena of Ares', 'Арена Ареса', 'La arena de Ares'), 'note' => self::t('Ares, final', 'Арес, финал', 'Ares, final'), 'image' => $d('arena')],
                ['name' => self::t("Prometheus' Fire", 'Огонь Прометея', 'El fuego de Prometeo'), 'note' => self::t('Zeus, final', 'Зевс, финал', 'Zeus, final'), 'image' => $d('prometheus')],
            ],
            'facts' => [
                ['label' => self::t('Genre', 'Жанр', 'Género'), 'value' => self::t('Voxel party game', 'Воксельная пати-игра', 'Party game de vóxeles')],
                ['label' => self::t('Modes', 'Режимы', 'Modos'), 'value' => self::t('Online Games for up to 16 players, solo run Path to Olympus', 'Онлайн-Игры до 16 игроков, одиночный забег Путь на Олимп', 'Juegos online de hasta 16 jugadores, partida en solitario Camino al Olimpo')],
                ['label' => self::t('Disciplines', 'Дисциплины', 'Pruebas'), 'value' => self::t('20 at launch', '20 на релизе', '20 de lanzamiento')],
                ['label' => self::t('Release', 'Релиз', 'Lanzamiento'), 'value' => self::t('Q1 2027', 'I квартал 2027', 'Primer trimestre de 2027')],
                ['label' => self::t('Platform', 'Платформа', 'Plataforma'), 'value' => self::t('PC (Steam)', 'ПК (Steam)', 'PC (Steam)')],
                ['label' => self::t('Developer', 'Разработчик', 'Desarrollador'), 'value' => self::t("Grab's Games", "Grab's Games", "Grab's Games")],
            ],
            'presskit' => "$dir/presskit.zip",
        ]);
    }

    private function posts(Game $owhap, Game $og): void
    {
        if (Post::exists()) {
            return;
        }

        Post::create([
            'slug' => 'the-studio-has-a-home',
            'title' => self::t('Grab\'s Games has a home', 'У Grab\'s Games появился дом', 'Grab\'s Games estrena casa'),
            'excerpt' => self::t(
                'Both of our games, news and a way to reach us now live in one place.',
                'Обе наши игры, новости и связь с нами теперь живут в одном месте.',
                'Nuestros dos juegos, las noticias y la forma de contactarnos ya viven en un solo sitio.',
            ),
            'body' => self::t(
                '<p>This is the new home of Grab\'s Games. Here you will find both of our games, <strong>Olympus, We Have A Problem</strong> and <strong>Olympus Games</strong>, news from development and a direct line to the studio.</p><p>Subscribe to the newsletter and we will write only when there is something worth reading: release dates, demos and big updates.</p>',
                '<p>Это новый дом Grab\'s Games. Здесь обе наши игры, <strong>Olympus, We Have A Problem</strong> и <strong>Olympus Games</strong>, новости разработки и прямая связь со студией.</p><p>Подпишитесь на рассылку, и мы будем писать только когда есть что почитать: даты релизов, демо и большие обновления.</p>',
                '<p>Esta es la nueva casa de Grab\'s Games. Aquí están nuestros dos juegos, <strong>Olympus, We Have A Problem</strong> y <strong>Olympus Games</strong>, noticias del desarrollo y una línea directa con el estudio.</p><p>Suscríbete y solo te escribiremos cuando haya algo que merezca la pena: fechas de lanzamiento, demos y grandes actualizaciones.</p>',
            ),
            'cover' => 'games/owhap/cover.webp',
            'published_at' => now(),
        ]);

        Post::create([
            'slug' => 'meet-olympus-games',
            'game_id' => $og->id,
            'title' => self::t('Meet Olympus Games', 'Знакомьтесь: Olympus Games', 'Os presentamos Olympus Games'),
            'excerpt' => self::t(
                'Our second game: the bored gods of Olympus hold their own Games, and you are the contestant.',
                'Наша вторая игра: заскучавшие боги Олимпа устраивают свои Игры, а участник в них ты.',
                'Nuestro segundo juego: los aburridos dioses del Olimpo organizan sus propios Juegos y el concursante eres tú.',
            ),
            'body' => self::t(
                '<p>Olympus Games is a voxel party game for up to 16 players. Twenty disciplines, each hosted by a god, medals for every place and a podium at the end of the evening.</p>',
                '<p>Olympus Games: воксельная пати-игра до 16 игроков. Двадцать дисциплин, каждую ведёт бог, медали за каждое место и подиум в конце вечера.</p>',
                '<p>Olympus Games es un party game de vóxeles para hasta 16 jugadores. Veinte pruebas, cada una presentada por un dios, medallas para cada puesto y un podio al final de la noche.</p>',
            ),
            'cover' => 'games/olympus-games/cover.webp',
            'published_at' => null,
        ]);
    }
}
