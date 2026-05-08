<?php

namespace App\Models\YouTube;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class YouTubeAccount extends Model
{
    protected $table = 'youtube_accounts';

    protected $fillable = [
        'user_id', 'google_id', 'connected_email', 'access_token', 'refresh_token',
        'token_expires_at', 'scopes', 'revoked_at', 'last_connected_at',
    ];

    protected function casts(): array
    {
        return [
            'access_token' => 'encrypted',
            'refresh_token' => 'encrypted',
            'token_expires_at' => 'datetime',
            'scopes' => 'array',
            'revoked_at' => 'datetime',
            'last_connected_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function channels(): HasMany
    {
        return $this->hasMany(YouTubeChannel::class, 'youtube_account_id');
    }

    public function tokenExpired(): bool
    {
        return ! $this->token_expires_at || $this->token_expires_at->subMinute()->isPast();
    }
}
