<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('queue:work --stop-when-empty --tries=3')
    ->everyFiveMinutes()
    ->withoutOverlapping();

Schedule::call(function () {
    \App\Models\YouTube\YouTubeChannel::query()
        ->whereNotNull('youtube_account_id')
        ->where(fn ($query) => $query->whereNull('last_synced_at')->orWhere('last_synced_at', '<', now()->subHours(6)))
        ->chunkById(50, function ($channels) {
            foreach ($channels as $channel) {
                \App\Jobs\SyncYouTubeChannelJob::dispatch($channel->id);
            }
        });
})->hourly()->name('youtube-auto-sync')->withoutOverlapping();
