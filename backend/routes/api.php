<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('site', [SiteController::class, 'show']);
Route::get('games', [GameController::class, 'index']);
Route::get('games/{slug}', [GameController::class, 'show']);
Route::get('posts', [PostController::class, 'index']);
Route::get('posts/{slug}', [PostController::class, 'show']);

Route::middleware('throttle:forms')->group(function () {
    Route::post('contact', [ContactController::class, 'store']);
    Route::post('subscribe', [SubscriptionController::class, 'store']);
});

Route::get('subscribe/confirm/{token}', [SubscriptionController::class, 'confirm']);
Route::get('unsubscribe/{token}', [SubscriptionController::class, 'unsubscribe']);
