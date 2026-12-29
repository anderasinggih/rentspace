<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ShortcutController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Jalur API untuk integrasi eksternal (Shortcut iPhone, dll)
|
*/

Route::prefix('v1')->group(function () {
    Route::post('/shortcut/unit-action', [ShortcutController::class, 'handleAction']);
    Route::post('/wa/webhook', [\App\Http\Controllers\Api\WhatsAppWebhookController::class, 'handle']);
    Route::get('/wa/broadcast-targets', [\App\Http\Controllers\Api\WhatsAppWebhookController::class, 'getBroadcastTargets']);
    Route::match(['get', 'post'], '/wa/initial-promo', [\App\Http\Controllers\Api\WhatsAppWebhookController::class, 'syncInitialPromo']);
});

// Media Hosting untuk Blacklist Lintas Web (Rentalin & RentSpace)
Route::middleware([\App\Http\Middleware\RentalinMediaCors::class, 'throttle:60,1'])
    ->prefix('rentalin-media')
    ->group(function () {
        Route::options('/upload', fn () => response()->noContent(204));
        Route::post('/upload', [\App\Http\Controllers\Api\RentalinMediaController::class, 'upload']);
        Route::options('/delete', fn () => response()->noContent(204));
        Route::post('/delete', [\App\Http\Controllers\Api\RentalinMediaController::class, 'delete']);
    });
