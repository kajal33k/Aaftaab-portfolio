<?php

namespace App\Models\YouTube;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VideoAnalytics extends Model
{
    protected $table = 'video_analytics';

    protected $fillable = [
        'youtube_video_id', 'youtube_channel_id', 'metric_date', 'views',
        'estimated_minutes_watched', 'likes', 'comments', 'subscribers_gained',
        'average_view_duration', 'engagement_rate', 'traffic_sources', 'raw_payload',
    ];

    protected function casts(): array
    {
        return [
            'metric_date' => 'date',
            'traffic_sources' => 'array',
            'raw_payload' => 'array',
        ];
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(YouTubeVideo::class, 'youtube_video_id');
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(YouTubeChannel::class, 'youtube_channel_id');
    }
}
