<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortClip extends Model
{
    protected $fillable = [
        'title',
        'category',
        'views',
        'image_url',
        'video_url',
    ];
}
