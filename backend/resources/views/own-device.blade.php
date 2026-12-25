<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>GrabsGames</title>
    <style>
        body { margin: 0; min-height: 100dvh; display: grid; place-items: center; background: #0f101c; color: #f6f2e8; font: 1.1rem/1.5 system-ui, sans-serif; }
        main { max-width: 32rem; padding: 2rem; }
        h1 { font-size: 1.6rem; line-height: 1.2; }
        a { color: #ffcf4d; }
    </style>
</head>
<body>
<main>
    @if ($own)
        <h1>Это устройство больше не учитывается</h1>
        <p>Заходы из этого браузера не попадут в статистику сайта.</p>
        <p><a href="{{ url('/api/ignore-me?undo=1') }}">Учитывать снова</a></p>
    @else
        <h1>Это устройство снова учитывается</h1>
        <p>Заходы из этого браузера будут видны в статистике.</p>
        <p><a href="{{ url('/api/ignore-me') }}">Не учитывать</a></p>
    @endif
    <p><a href="{{ config('site.frontend_url') }}">На сайт</a></p>
</main>
</body>
</html>
