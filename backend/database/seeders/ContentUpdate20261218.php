<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Post;
use App\Models\StudioProfile;
use Illuminate\Database\Seeder;

/**
 * Content changes of 18.12.2026 (owner): new founder story, "in development" fact,
 * Olympus Games with more intrigue (classified disciplines) and its teaser news post.
 * Safe to run again: it only sets these fields.
 * Server: php artisan db:seed --class=ContentUpdate20261218 --force
 */
class ContentUpdate20261218 extends Seeder
{
    public function run(): void
    {
        $this->founder();
        $this->olympusGames();
        $this->post();
    }

    private function founder(): void
    {
        $p = StudioProfile::current();
        $p->founder_bio = [
            'ru' => "Привет, я Денис. С 2023 года занимаюсь разработкой. Территориально нахожусь в Барселоне. Grab's Games: это я и несколько художников и композиторов на фрилансе, с которыми я обожаю работать.\n\n"
                ."Я делаю игры, в которые хочу играть сам: громкие, немного дурацкие, с мифами, которые дают сдачи. Olympus, We Have A Problem начиналась как эксперимент с тысячей врагов на экране и выросла в полноценный roguelite с издателем. Olympus Games: её яркая противоположность, пати-игра, где заскучавшие боги Олимпа устраивают свои Игры для кубических людей.\n\n"
                ."Я пишу код, придумываю системы, рисую много пикселей и пишу музыку. Игроки, пресса и издатели: пишите, я читаю каждое сообщение.",
            'en' => "Hi, I'm Denis. I've been making games since 2023, and I'm based in Barcelona. Grab's Games is me plus a few freelance artists and composers I love working with.\n\n"
                ."I make the games I want to play myself: loud, a bit silly, with myths that fight back. Olympus, We Have A Problem started as an experiment with a thousand enemies on screen and grew into a full roguelite with a publisher behind it. Olympus Games is its bright opposite: a party game where the bored gods of Olympus hold their own Games for cube people.\n\n"
                ."I write the code, design the systems, draw a lot of the pixels and write music. Players, press and publishers: write to me, I read every message.",
            'es' => "Hola, soy Denis. Hago juegos desde 2023 y vivo en Barcelona. Grab's Games soy yo y algunos artistas y compositores freelance con los que me encanta trabajar.\n\n"
                ."Hago los juegos a los que quiero jugar: ruidosos, un poco locos, con mitos que devuelven el golpe. Olympus, We Have A Problem empezó como un experimento con mil enemigos en pantalla y creció hasta ser un roguelite completo con editora. Olympus Games es su opuesto luminoso: un party game donde los aburridos dioses del Olimpo organizan sus propios Juegos para gente de cubos.\n\n"
                ."Escribo el código, diseño los sistemas, dibujo muchos píxeles y compongo música. Jugadores, prensa y editoras: escribidme, leo todos los mensajes.",
        ];
        $p->save();

        $facts = $p->founder_facts;
        foreach ($facts as &$f) {
            if (($f['label']['ru'] ?? '') === 'в геймдеве') {
                $f['label'] = ['en' => 'in development', 'ru' => 'в разработке', 'es' => 'en desarrollo'];
            }
        }
        $p->founder_facts = $facts;
        $p->save();
    }

    private function olympusGames(): void
    {
        $t = fn ($en, $ru, $es) => ['en' => $en, 'ru' => $ru, 'es' => $es];
        $dir = 'games/olympus-games';
        $g = Game::where('slug', 'olympus-games')->firstOrFail();

        $g->description = $t(
            'The gods of Olympus are bored, and that never ends well for mortals. So they built a show of their own, and you are the contestant. More we cannot say yet: Zeus is reading over our shoulder.',
            'Боги Олимпа заскучали, а для смертных это никогда не заканчивается хорошо. Поэтому они устроили своё шоу, и участник в нём ты. Больше пока сказать не можем: Зевс читает через плечо.',
            'Los dioses del Olimpo se aburren, y eso nunca acaba bien para los mortales. Así que se han montado su propio espectáculo, y el concursante eres tú. No podemos contar más: Zeus está leyendo por encima del hombro.',
        );
        $g->features = [
            [
                'title' => $t('Hosted by the gods', 'Ведут сами боги', 'Presentado por los dioses'),
                'text' => $t(
                    'Every discipline has its own giant host from Olympus, and the host is watching you personally. Good luck being boring.',
                    'У каждой дисциплины свой ведущий с Олимпа, огромный, и смотрит он лично на тебя. Попробуй тут быть скучным.',
                    'Cada prueba tiene su propio presentador gigante del Olimpo, y te está mirando a ti. Suerte intentando ser aburrido.',
                ),
                'media' => "$dir/video/cheese.mp4",
            ],
            [
                'title' => $t('Twenty disciplines', 'Двадцать дисциплин', 'Veinte pruebas'),
                'text' => $t(
                    'From cozy to catastrophic. Which ones exactly is still classified, but we can tell you this much: there is cheese.',
                    'От уютных до катастрофических. Какие именно, пока засекречено, но кое-что сказать можем: там есть сыр.',
                    'De acogedoras a catastróficas. Cuáles exactamente sigue siendo secreto, pero algo podemos decir: hay queso.',
                ),
                'media' => "$dir/video/olive.mp4",
            ],
            [
                'title' => $t('Up to 16 players online', 'До 16 игроков онлайн', 'Hasta 16 jugadores online'),
                'text' => $t(
                    'Medals instead of elimination, a podium for the best and a lot of shame for everyone else.',
                    'Медали вместо вылета, подиум для лучших и много позора для всех остальных.',
                    'Medallas en lugar de eliminación, un podio para los mejores y mucha vergüenza para el resto.',
                ),
                'media' => "$dir/shots/01.webp",
            ],
            [
                'title' => $t('Your own mortal', 'Твой смертный', 'Tu propio mortal'),
                'text' => $t(
                    'Hermes signs you up himself. Pick a face, a haircut and an outfit worthy of the gods (or at least of their laughter).',
                    'Записывает тебя сам Гермес. Выбери лицо, причёску и наряд, достойные богов (или хотя бы их смеха).',
                    'Te inscribe el propio Hermes. Elige una cara, un peinado y un atuendo dignos de los dioses (o al menos de sus risas).',
                ),
                'media' => "$dir/features/signup.webp",
            ],
        ];
        $g->highlights_title = $t('Disciplines: classified', 'Дисциплины: засекречено', 'Pruebas: alto secreto');
        $teaser = fn ($n, $key, $en, $ru, $es) => [
            'name' => $t("Discipline $n", "Дисциплина $n", "Prueba $n"),
            'note' => $t($en, $ru, $es),
            'image' => "$dir/teasers/$key.webp",
            'secret' => true,
        ];
        $g->highlights = [
            $teaser('01', 'cheese', 'Cheese. Wine. Panic.', 'Сыр. Вино. Паника.', 'Queso. Vino. Pánico.'),
            $teaser('02', 'medusa', "Don't move. Grandma is watching.", 'Не шевелись. Бабуля смотрит.', 'No te muevas. La abuela está mirando.'),
            $teaser('03', 'storm', 'The floor has plans for you.', 'У пола на тебя свои планы.', 'El suelo tiene planes para ti.'),
            $teaser('04', 'race', 'Fragile. Handle with chaos.', 'Хрупкое. Обращаться хаотично.', 'Frágil. Manipular con caos.'),
            $teaser('05', 'olive', 'Big. Round. Green. Angry.', 'Большая. Круглая. Зелёная. Злая.', 'Grande. Redonda. Verde. Furiosa.'),
            $teaser('06', 'arena', 'Ares wants a show.', 'Арес хочет зрелищ.', 'Ares quiere espectáculo.'),
        ];
        $g->screenshots = ["$dir/shots/01.webp", "$dir/shots/02.webp", "$dir/shots/03.webp", "$dir/shots/04.webp"];
        $g->loops = [
            ['src' => "$dir/video/icarus.mp4", 'poster' => "$dir/video/icarus-poster.webp", 'caption' => $t('A small preview', 'Чуть-чуть геймплея', 'Un pequeño adelanto')],
        ];
        $facts = $g->facts;
        foreach ($facts as &$f) {
            if (($f['label']['en'] ?? '') === 'Modes') {
                $f['value'] = $t('Online for up to 16 players and a solo mode', 'Онлайн до 16 игроков и одиночный режим', 'Online para hasta 16 jugadores y un modo en solitario');
            }
        }
        $g->facts = $facts;
        $g->save();
    }

    private function post(): void
    {
        if (! Post::where('slug', 'meet-olympus-games')->exists()) {
            return;
        }
        $post = Post::where('slug', 'meet-olympus-games')->firstOrFail();
        $post->title = ['en' => 'Meet Olympus Games', 'ru' => 'Знакомьтесь: Olympus Games', 'es' => 'Os presentamos Olympus Games'];
        $post->excerpt = [
            'en' => 'Our second game: the bored gods of Olympus build themselves a show, and mortals are the contestants. Coming to PC in Q1 2027.',
            'ru' => 'Наша вторая игра: заскучавшие боги Олимпа устраивают себе шоу, а участники в нём смертные. Выходит на ПК в первом квартале 2027.',
            'es' => 'Nuestro segundo juego: los aburridos dioses del Olimpo se montan un espectáculo y los concursantes son los mortales. Llega a PC en el primer trimestre de 2027.',
        ];
        $post->body = [
            'en' => '<p>Our second game has a name: <strong>Olympus Games</strong>.</p>'
                .'<p>The gods of Olympus got bored. A bored god is a dangerous god, so they built themselves a show, and mortals are the contestants. Up to 16 cube people, twenty disciplines, and every one of them hosted by a god who takes it very personally. Medals for the brave, a podium for the best and a lot of shame for everyone else.</p>'
                .'<p>What exactly happens in those disciplines is still classified. Let\'s just say there is cheese, there is wine, and somebody\'s grandmother is involved.</p>'
                .'<p>Olympus Games is coming to PC in the first quarter of 2027. Subscribe to the newsletter to be the first to see more.</p>',
            'ru' => '<p>У нашей второй игры есть имя: <strong>Olympus Games</strong>.</p>'
                .'<p>Боги Олимпа заскучали. А скучающий бог опасен, поэтому они устроили себе шоу, и участники в нём смертные. До 16 кубических человечков, двадцать дисциплин, и каждую ведёт бог, который воспринимает всё очень лично. Медали для смелых, подиум для лучших и много позора для всех остальных.</p>'
                .'<p>Что именно происходит в этих дисциплинах, пока засекречено. Скажем только: там есть сыр, есть вино, и в деле замешана чья-то бабушка.</p>'
                .'<p>Olympus Games выходит на ПК в первом квартале 2027 года. Подпишитесь на рассылку, чтобы первыми увидеть больше.</p>',
            'es' => '<p>Nuestro segundo juego ya tiene nombre: <strong>Olympus Games</strong>.</p>'
                .'<p>Los dioses del Olimpo se aburrían. Un dios aburrido es un dios peligroso, así que se montaron un espectáculo, y los concursantes son los mortales. Hasta 16 personas de cubos, veinte pruebas, y cada una presentada por un dios que se lo toma muy a pecho. Medallas para los valientes, un podio para los mejores y mucha vergüenza para el resto.</p>'
                .'<p>Lo que pasa exactamente en esas pruebas sigue siendo alto secreto. Solo diremos que hay queso, hay vino y la abuela de alguien está metida en el asunto.</p>'
                .'<p>Olympus Games llega a PC en el primer trimestre de 2027. Suscríbete a la newsletter para ser el primero en ver más.</p>',
        ];
        $post->cover = 'games/olympus-games/cover.webp';
        $post->published_at ??= now();
        $post->save();
    }
}
