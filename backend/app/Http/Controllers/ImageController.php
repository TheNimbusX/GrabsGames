<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * /api/img/{width}/{path}: a smaller WebP copy of an uploaded image, made once and kept in
 * storage/app/public/_cache/img. On the server nginx serves the cached copy directly.
 */
class ImageController extends Controller
{
    public const WIDTHS = [320, 640, 960, 1280];

    public function show(int $width, string $path): BinaryFileResponse
    {
        abort_unless(in_array($width, self::WIDTHS, true), 404);
        abort_if(str_contains($path, '..') || str_starts_with($path, '_cache'), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        $target = $disk->path("_cache/img/{$width}/{$path}.webp");
        if (! is_file($target) || filemtime($target) < $disk->lastModified($path)) {
            File::ensureDirectoryExists(dirname($target));
            $this->resize($disk->path($path), $target, $width);
        }

        return response()->file($target, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=2592000',
        ]);
    }

    private function resize(string $source, string $target, int $width): void
    {
        $image = @imagecreatefromstring((string) file_get_contents($source));
        abort_if($image === false, 404);

        if (imagesx($image) > $width) {
            $scaled = imagescale($image, $width, -1, IMG_BICUBIC);
            imagedestroy($image);
            $image = $scaled;
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);
        imagewebp($image, $target, 82);
        imagedestroy($image);
    }
}
