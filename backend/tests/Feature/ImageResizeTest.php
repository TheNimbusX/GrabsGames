<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageResizeTest extends TestCase
{
    public function test_it_makes_and_caches_a_smaller_webp(): void
    {
        Storage::fake('public');
        Storage::disk('public')->putFileAs('games', UploadedFile::fake()->image('big.png', 1600, 800), 'big.png');

        $response = $this->get('/api/img/320/games/big.png');
        $response->assertOk()->assertHeader('Content-Type', 'image/webp');

        $cached = Storage::disk('public')->path('_cache/img/320/games/big.png.webp');
        $this->assertFileExists($cached);
        $this->assertSame(320, getimagesize($cached)[0]);
    }

    public function test_it_refuses_odd_widths_and_paths(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('a.png', 'x');

        $this->get('/api/img/333/a.png')->assertNotFound();
        $this->get('/api/img/320/../.env')->assertNotFound();
        $this->get('/api/img/320/missing.png')->assertNotFound();
    }
}
