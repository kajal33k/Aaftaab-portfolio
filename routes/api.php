<?php

use App\Http\Controllers\Api\YouTubeApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.token', 'throttle:120,1'])->prefix('youtube')->group(function () {
    Route::get('/dashboard', [YouTubeApiController::class, 'dashboard']);
    Route::get('/channels', [YouTubeApiController::class, 'channels']);
    Route::get('/videos', [YouTubeApiController::class, 'videos']);
    Route::post('/channels/{channel}/sync', [YouTubeApiController::class, 'sync']);
});
