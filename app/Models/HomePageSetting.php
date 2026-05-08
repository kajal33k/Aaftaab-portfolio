<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HomePageSetting extends Model
{
    protected $fillable = [
        'hero_name',
        'hero_highlight',
        'hero_tagline',
        'hero_description',
        'subscribers',
        'total_views',
        'total_songs',
        'youtube_url',
        'spotify_url',
        'latest_release_url',
        'notify_url',
        'upcoming_title',
        'upcoming_subtitle',
        'about_title',
        'about_text',
        'listen_title',
    ];
}
