<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = [
        'title',
        'category',
        'image_url',
        'song_url',
        'youtube_video_id',
        'youtube_thumbnail_url',
        'youtube_title',
    ];
}
