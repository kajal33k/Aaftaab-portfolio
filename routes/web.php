<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\YouTubeDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
Route::get('/about', [HomeController::class,'about'])->name('frontend.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('frontend.contact');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard', [DashboardController::class, 'update'])->name('dashboard.update');
Route::post('/dashboard/fetch-youtube', [DashboardController::class, 'fetchYoutube'])
    ->middleware('throttle:10000,1440')
    ->name('dashboard.fetch-youtube');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'throttle:120,1'])->prefix('admin/youtube')->name('youtube.')->group(function () {
    Route::get('/', [YouTubeDashboardController::class, 'index'])->name('dashboard');
    Route::get('/oauth/redirect', [YouTubeDashboardController::class, 'redirect'])->name('oauth.redirect');
    Route::get('/oauth/callback', [YouTubeDashboardController::class, 'callback'])->name('oauth.callback');
    Route::post('/accounts/{account}/revoke', [YouTubeDashboardController::class, 'revoke'])->name('accounts.revoke');
    Route::post('/channels', [YouTubeDashboardController::class, 'storeChannel'])->name('channels.store');
    Route::post('/channels/{channel}/sync', [YouTubeDashboardController::class, 'sync'])->name('channels.sync');
});
