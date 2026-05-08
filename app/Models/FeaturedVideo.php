<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeaturedVideo extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'views',
        'duration',
        'image_url',
        'video_url',
    ];
}
