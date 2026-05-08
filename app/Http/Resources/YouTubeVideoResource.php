<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class YouTubeVideoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'video_id' => $this->video_id,
            'title' => $this->title,
            'description' => $this->description,
            'tags' => $this->tags,
            'published_at' => $this->published_at,
            'duration' => $this->duration,
            'duration_seconds' => $this->duration_seconds,
            'thumbnail_urls' => $this->thumbnail_urls,
            'view_count' => $this->view_count,
            'like_count' => $this->like_count,
            'comment_count' => $this->comment_count,
            'privacy_status' => $this->privacy_status,
            'embeddable' => $this->embeddable,
            'is_short' => $this->is_short,
            'video_url' => $this->video_url,
            'last_synced_at' => $this->last_synced_at,
        ];
    }
}
