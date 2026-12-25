<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\HitController;
use App\Http\Controllers\Api\OwnDeviceController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('site', [SiteController::class, 'show']);

// Smaller WebP copies of uploaded images (see ImageController). nginx serves cached copies directly.
Route::get('img/{width}/{path}', [ImageController::class, 'show'])->whereNumber('width')->where('path', '.+');
Route::get('games', [GameController::class, 'index']);
Route::get('games/{slug}', [GameController::class, 'show']);
Route::get('posts', [PostController::class, 'index']);
Route::get('posts/{slug}', [PostController::class, 'show']);

Route::get('ignore-me', OwnDeviceController::class);
Route::post('hit', [HitController::class, 'store'])->middleware('throttle:hits');

Route::middleware('throttle:forms')->group(function () {
    Route::post('contact', [ContactController::class, 'store']);
    Route::post('subscribe', [SubscriptionController::class, 'store']);
});

Route::get('subscribe/confirm/{token}', [SubscriptionController::class, 'confirm']);
Route::get('unsubscribe/{token}', [SubscriptionController::class, 'unsubscribe']);
// One-click unsubscribe of the mail apps (RFC 8058): they send a POST to the List-Unsubscribe address.
Route::post('unsubscribe/{token}', [SubscriptionController::class, 'unsubscribe']);
