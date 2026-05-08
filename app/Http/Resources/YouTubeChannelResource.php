<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class YouTubeChannelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'channel_id' => $this->channel_id,
            'title' => $this->title,
            'handle' => $this->handle,
            'description' => $this->description,
            'subscriber_count' => $this->subscriber_count,
            'view_count' => $this->view_count,
            'video_count' => $this->video_count,
            'profile_image_url' => $this->profile_image_url,
            'banner_image_url' => $this->banner_image_url,
            'last_synced_at' => $this->last_synced_at,
        ];
    }
}
