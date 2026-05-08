<?php

namespace App\Jobs;

use App\Models\YouTube\YouTubeChannel;
use App\Services\YouTube\YouTubeSyncService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncYouTubeChannelJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 90;

    public function __construct(public int $channelId)
    {
    }

    public function handle(YouTubeSyncService $sync): void
    {
        $channel = YouTubeChannel::with('account', 'user')->findOrFail($this->channelId);
        $startedAt = now();

        try {
            $sync->syncChannelById($channel);
            $processed = $sync->syncUploads($channel->fresh('account'));
            $sync->syncAnalytics($channel->fresh('account'));
            $sync->log($channel, 'full_sync', 'success', [
                'processed_count' => $processed,
                'started_at' => $startedAt,
            ]);
        } catch (\Throwable $exception) {
            $sync->log($channel, 'full_sync', 'failed', [
                'message' => $exception->getMessage(),
                'started_at' => $startedAt,
            ]);

            throw $exception;
        }
    }
}
