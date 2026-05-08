<?php

namespace App\Models\YouTube;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YouTubeVideo extends Model
{
    protected $table = 'youtube_videos';

    protected $fillable = [
        'youtube_channel_id', 'video_id', 'title', 'description', 'tags', 'category_id',
        'published_at', 'duration', 'duration_seconds', 'default_language', 'has_captions',
        'thumbnail_urls', 'view_count', 'like_count', 'comment_count', 'privacy_status',
        'embeddable', 'topic_categories', 'region_restrictions', 'live_broadcast_content',
        'video_url', 'is_short', 'raw_payload', 'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'published_at' => 'datetime',
            'has_captions' => 'boolean',
            'thumbnail_urls' => 'array',
            'view_count' => 'integer',
            'like_count' => 'integer',
            'comment_count' => 'integer',
            'embeddable' => 'boolean',
            'topic_categories' => 'array',
            'region_restrictions' => 'array',
            'is_short' => 'boolean',
            'raw_payload' => 'array',
            'last_synced_at' => 'datetime',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(YouTubeChannel::class, 'youtube_channel_id');
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(VideoAnalytics::class, 'youtube_video_id');
    }
}
