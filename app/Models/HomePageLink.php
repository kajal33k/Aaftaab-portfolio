<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomePageLink extends Model
{
    protected $fillable = [
        'type',
        'label',
        'url',
        'icon',
    ];
}
