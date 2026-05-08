<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\YouTube\YouTubeChannel;
use App\Models\YouTube\YouTubeVideo;

class YouTubeRepository
{
    public function dashboard(User $user): array
    {
        $channels = YouTubeChannel::where('user_id', $user->id);
        $videos = YouTubeVideo::whereHas('channel', fn ($query) => $query->where('user_id', $user->id));

        return [
            'channels' => (clone $channels)->count(),
            'videos' => (clone $videos)->count(),
            'shorts' => (clone $videos)->where('is_short', true)->count(),
            'views' => (clone $channels)->sum('view_count'),
            'subscribers' => (clone $channels)->sum('subscriber_count'),
            'topVideos' => (clone $videos)->with('channel')->orderByDesc('view_count')->limit(8)->get(),
            'recentVideos' => (clone $videos)->with('channel')->latest('published_at')->limit(8)->get(),
            'channelsList' => (clone $channels)->latest('last_synced_at')->get(),
        ];
    }
}
