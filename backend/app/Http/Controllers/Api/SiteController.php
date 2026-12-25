<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Game;
use App\Models\SocialLink;
use App\Models\StudioProfile;
use App\Support\Locale;
use App\Support\Media;
use Illuminate\Http\JsonResponse;

class SiteController extends Controller
{
    public function show(): JsonResponse
    {
        $profile = StudioProfile::current();

        return response()->json([
            'locale' => app()->getLocale(),
            'hero' => [
                'title' => Locale::pick($profile->hero_title),
                'text' => Locale::pick($profile->hero_text),
            ],
            'founder' => [
                'name' => $profile->founder_name,
                'role' => Locale::pick($profile->founder_role),
                'bio' => Locale::pick($profile->founder_bio),
                'photo' => Media::sized($profile->founder_photo, 640),
                'facts' => collect($profile->founder_facts ?? [])->map(fn ($f) => [
                    'value' => Locale::pick($f['value'] ?? null),
                    'label' => Locale::pick($f['label'] ?? null),
                ])->values(),
            ],
            'ticker' => collect($profile->ticker ?? [])->map(fn ($t) => Locale::pick($t))->filter()->values(),
            'socials' => SocialLink::visible()->get(['platform', 'label', 'url']),
            'verification' => array_filter([
                'google' => $profile->verify_google,
                'yandex' => $profile->verify_yandex,
                'bing' => $profile->verify_bing,
            ]) ?: null,
            'games' => GameResource::collection(Game::published()->get()),
        ]);
    }
}
