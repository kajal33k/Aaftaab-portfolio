<?php

namespace App\Models\YouTube;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YouTubeChannel extends Model
{
    protected $table = 'youtube_channels';

    protected $fillable = [
        'youtube_account_id', 'user_id', 'channel_id', 'title', 'handle', 'description',
        'country', 'keywords', 'profile_image_url', 'banner_image_url', 'upload_playlist_id',
        'subscriber_count', 'view_count', 'video_count', 'raw_payload', 'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'subscriber_count' => 'integer',
            'view_count' => 'integer',
            'video_count' => 'integer',
            'raw_payload' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(YouTubeAccount::class, 'youtube_account_id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(YouTubeVideo::class, 'youtube_channel_id');
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(VideoAnalytics::class, 'youtube_channel_id');
    }
}
