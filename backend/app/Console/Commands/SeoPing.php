<?php

namespace App\Console\Commands;

use App\Jobs\SubmitToIndexNow;
use App\Models\Game;
use App\Models\Post;
use Illuminate\Console\Command;

class SeoPing extends Command
{
    protected $signature = 'seo:ping';

    protected $description = 'Send every page of the site to IndexNow (Bing, Yandex and others)';

    public function handle(): int
    {
        $job = new SubmitToIndexNow([
            '/', '/news',
            ...Game::published()->pluck('slug')->map(fn (string $s) => "/games/$s"),
            ...Post::published()->pluck('slug')->map(fn (string $s) => "/news/$s"),
        ]);
        $job->handle();
        $this->info('Sent '.count($job->urls(config('site.frontend_url'))).' addresses.');

        return self::SUCCESS;
    }
}
