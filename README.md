# GrabsGames: сайт студии

Лендинг студии Grab's Games: главная, страницы игр, новости, подписка и форма связи.
Языки: EN (по умолчанию, без префикса), RU (`/ru`), ES (`/es`).

- `frontend/`: Nuxt 4 (SSR), Tailwind CSS 4, @nuxtjs/i18n, иконки Lucide и Simple Icons.
- `backend/`: Laravel 12 (PHP 8.4), SQLite локально, админка Filament 4 на `/admin`.
- `tools/`: запуск всего сразу и импорт арта из папок игр.

## Запуск локально

Нужны Node 22+, PHP 8.2+ (на этом компьютере стоит `C:\Users\d.grab\php84`), Composer, Python 3 с Pillow (только для импорта арта), ffmpeg.

```
npm run dev
```

Поднимает три процесса: Laravel API на http://127.0.0.1:8000, очередь писем и Nuxt на http://localhost:3000.
Если `php` в PATH старше 8.2, укажите путь в переменной `PHP_BIN`.

Первый запуск на чистой копии:

```
cd backend
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
cd ../frontend
npm install
cd ..
npm run assets
```

## Админка

http://127.0.0.1:8000/admin. Логин и пароль задаются в `backend/.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`) и создаются сидером.
Ещё одного пользователя можно добавить командой `php artisan make:filament-user`.

В админке:
- **News**: новости на трёх языках. Пустая дата публикации = черновик. Кнопка «Email subscribers» рассылает опубликованную новость подтверждённым подписчикам, каждому на его языке.
- **Games**: тексты, ссылки (Steam, itch, Discord), дата релиза, логотип, арт, видео, скриншоты, фичи, боги/дисциплины, факт-лист, пресс-кит.
- **Visits**: журнал посещений: когда, из какого города, откуда пришли, что открыли, сколько пробыли, куда перешли. **Dashboard**: сводка за выбранный период.
- **Studio & founder**: заголовок главной, текст и фото «Об авторе», цифры, бегущая строка.
- **Social links**: соцсети в футере и блоке контактов.
- **Messages**: заявки из формы связи. **Subscribers**: подписчики и выгрузка в CSV.

Письма локально не отправляются, а пишутся в `backend/storage/logs/laravel.log`.
Адрес, куда приходят заявки: `CONTACT_MAIL_TO` в `backend/.env`.

## Письма

Все письма сайта собраны на одном шаблоне `backend/resources/views/components/letter.blade.php` (части: `letter/text`, `letter/button`, `letter/panel`), тексты лежат в `backend/lang/*/mail.php`. Тема `studio`, `night` или `games` меняет шапку и цвет кнопки; новость берёт тему своей игры.

- Посмотреть письмо: `php artisan mail:sample letter --file=letter.html` (виды: `letter`, `confirm`, `post`, `contact`; `--locale=en|ru|es`).
- Отправить образец на один адрес: `php artisan mail:sample post --to=you@example.com`. В базу ничего не пишется.
- Шапки, карточки игр, края кнопок и значки рисует `python tools/mail_art.py` в `frontend/public/media/mail`. Для новой игры добавьте туда карточку, иначе в письме будет её обложка.

## Арт игр

`npm run assets` (`tools/import_assets.py`) берёт арт, скриншоты и видео из папок игр
(`Desktop\the-game-td-train` и `Desktop\Myth Happens`), только читая их, и кладёт:
- в `frontend/public/media/`: логотип студии, кей-арты обеих игр для первого экрана, картинку для соцсетей; фавиконы с рукой из логотипа;
- в `backend/storage/app/public/`: арт игр, видео-лупы, пресс-киты, фото основателя (это можно менять в админке).

Временное: логотип OWHAP вырезан из превью тестовой Steam-страницы (`tools/src/owhap_logo_cut.png`),
логотип и кей-арт будут заменены финальными.

## Выкладка на VPS

Сервер: Ubuntu 26.04, 217.180.3.30, домен grabsgames.fun. Вход только по SSH-ключу
(`~/.ssh/grabsgames_vps`, псевдоним `grabsgames` в `~/.ssh/config`), пароль отключён.

```
bash tools/deploy.sh            # обычная выкладка: собрать Nuxt здесь, залить бэкенд (git HEAD) и сборку, миграции, перезапуск
bash tools/deploy.sh --media    # плюс арт, видео и пресс-киты из backend/storage/app/public
```

Выкладывается только закоммиченный код бэкенда. На сервере:
- `/var/www/grabsgames` (пользователь `grabs`): `backend/` (Laravel, SQLite в `database/database.sqlite`), `frontend/.output` (Nuxt);
- nginx `deploy/nginx-grabsgames.conf`: страницы отдаёт Nuxt, `/api`, `/admin`, `/livewire`, `/storage` отдаёт Laravel;
- сервисы `grabsgames-web` (Nuxt) и `grabsgames-queue` (очередь писем), пул PHP-FPM `grabsgames`;
- секреты только в `/var/www/grabsgames/backend/.env` на сервере (шаблон `deploy/env.production`).

Контент, загруженный через админку на сервере, живёт только там: `--media` его не стирает, но и не скачивает.

## Статистика посещений

Считаем сами, без отслеживающих cookie и без IP в базе (`HitController`, `VisitRecorder`). Город берётся из локальной
базы DB-IP City Lite, владелец сети из DB-IP ASN Lite (`backend/storage/app/geo/*.mmdb`, в git не хранятся), на сервере
их раз в месяц обновляет таймер `grabsgames-geo.timer`. Обновить сразу или скачать себе: `php artisan geo:update`.

Боты: заход из дата-центра (`DataCentre`) скрыт, если посетитель не провёл на сайте 15 секунд, не перешёл по внешней
ссылке и начал не с русской страницы (так остаются люди с VPN). Скрытые видны в **Visits**, если снять фильтр «Without bots».

Себя не считаем: браузер, в котором открывали админку, и вся его домашняя сеть пропускаются. Для другого телефона
или коллеги один раз открыть https://grabsgames.fun/api/ignore-me (`?undo=1`, чтобы считать снова).

## Поисковики

- Заголовки, описания и вопросы с ответами для каждой игры правятся в **Games**; `{release}` заменяется датой релиза.
- Код подтверждения Google Search Console, Яндекс Вебмастера и Bing вставляется в **Studio & founder → Search engines**.
- Карта сайта: `/sitemap_index.xml`. О новых и изменённых страницах Bing и Яндекс узнают сами (IndexNow);
  отправить всё заново: `php artisan seo:ping` на сервере.
- Картинки для превью ссылок: `frontend/public/media/share/<slug>.jpg`, 1200×630 с логотипом.

## Бэкапы

Каждую ночь в 03:30 (UTC) сервер сам делает архив `/var/backups/grabsgames/grabsgames-ГГГГ-ММ-ДД.tar.gz`:
база (снимок SQLite с проверкой целостности), всё загруженное через админку (без кеша картинок) и `.env`.
Хранятся 14 последних. Скрипт и таймер: `deploy/grabsgames-backup.*`.

Забрать свежий архив к себе на компьютер (хранятся 10 последних в `~/Backups/grabsgames`):

```
bash tools/pull-backup.sh
```

Сделать бэкап сразу: `ssh grabsgames systemctl start grabsgames-backup`.

Восстановление на сервере:

```
ssh grabsgames
systemctl stop grabsgames-web grabsgames-queue
cd /tmp && tar -xzf /var/backups/grabsgames/grabsgames-ДАТА.tar.gz
cp database.sqlite /var/www/grabsgames/backend/database/database.sqlite
cp -r public/. /var/www/grabsgames/backend/storage/app/public/
chown -R grabs:grabs /var/www/grabsgames/backend
systemctl start grabsgames-web grabsgames-queue
```

## Проверки

```
cd backend && php artisan test
cd frontend && npx nuxi typecheck && npx nuxi build
```
