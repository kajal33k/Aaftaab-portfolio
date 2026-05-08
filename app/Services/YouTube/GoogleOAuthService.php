<?php

namespace App\Services\YouTube;

use App\Models\User;
use App\Models\YouTube\YouTubeAccount;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleOAuthService
{
    public function redirectUrl(User $user): string
    {
        $this->ensureConfigured();

        $state = Str::random(48);

        session([
            'youtube_oauth_state' => $state,
            'youtube_oauth_user_id' => $user->id,
        ]);

        return config('services.youtube.oauth_url').'?'.http_build_query([
            'client_id' => config('services.youtube.client_id'),
            'redirect_uri' => config('services.youtube.redirect_uri'),
            'response_type' => 'code',
            'scope' => implode(' ', config('services.youtube.scopes')),
            'access_type' => 'offline',
            'prompt' => 'consent',
            'include_granted_scopes' => 'true',
            'state' => $state,
        ]);
    }

    public function handleCallback(User $user, string $code, string $state): YouTubeAccount
    {
        $this->ensureConfigured();

        if (! hash_equals((string) session('youtube_oauth_state'), $state)) {
            throw new RuntimeException('Invalid OAuth state.');
        }

        $tokens = $this->requestTokens([
            'code' => $code,
            'client_id' => config('services.youtube.client_id'),
            'client_secret' => config('services.youtube.client_secret'),
            'redirect_uri' => config('services.youtube.redirect_uri'),
            'grant_type' => 'authorization_code',
        ]);

        $profile = $this->profile($tokens['access_token']);

        return YouTubeAccount::updateOrCreate(
            [
                'user_id' => $user->id,
                'connected_email' => $profile['email'] ?? $user->email,
            ],
            [
                'google_id' => $profile['sub'] ?? null,
                'access_token' => $tokens['access_token'],
                'refresh_token' => $tokens['refresh_token'] ?? null,
                'token_expires_at' => now()->addSeconds((int) ($tokens['expires_in'] ?? 3600)),
                'scopes' => explode(' ', $tokens['scope'] ?? ''),
                'revoked_at' => null,
                'last_connected_at' => now(),
            ]
        );
    }

    public function accessToken(YouTubeAccount $account): string
    {
        if (! $account->tokenExpired()) {
            return $account->access_token;
        }

        if (! $account->refresh_token) {
            throw new RuntimeException('YouTube account must be reconnected.');
        }

        $tokens = $this->requestTokens([
            'client_id' => config('services.youtube.client_id'),
            'client_secret' => config('services.youtube.client_secret'),
            'refresh_token' => $account->refresh_token,
            'grant_type' => 'refresh_token',
        ]);

        $account->update([
            'access_token' => $tokens['access_token'],
            'token_expires_at' => now()->addSeconds((int) ($tokens['expires_in'] ?? 3600)),
            'scopes' => explode(' ', $tokens['scope'] ?? implode(' ', config('services.youtube.scopes'))),
        ]);

        return $account->fresh()->access_token;
    }

    public function revoke(YouTubeAccount $account): void
    {
        $token = $account->refresh_token ?: $account->access_token;

        if ($token) {
            Http::asForm()->post(config('services.youtube.revoke_url'), ['token' => $token]);
        }

        $account->update([
            'access_token' => null,
            'refresh_token' => null,
            'revoked_at' => now(),
        ]);
    }

    private function requestTokens(array $payload): array
    {
        try {
            return Http::asForm()
                ->timeout(15)
                ->post(config('services.youtube.token_url'), $payload)
                ->throw()
                ->json();
        } catch (RequestException $exception) {
            throw new RuntimeException('Google OAuth token request failed.', previous: $exception);
        }
    }

    private function ensureConfigured(): void
    {
        $missing = collect([
            'GOOGLE_CLIENT_ID' => config('services.youtube.client_id'),
            'GOOGLE_CLIENT_SECRET' => config('services.youtube.client_secret'),
            'GOOGLE_REDIRECT_URI' => config('services.youtube.redirect_uri'),
        ])->filter(fn ($value) => blank($value))->keys();

        if ($missing->isNotEmpty()) {
            throw new RuntimeException('Google OAuth is not configured. Missing: '.$missing->implode(', ').'. Add these to .env and run php artisan config:clear.');
        }
    }

    private function profile(string $accessToken): array
    {
        return Http::withToken($accessToken)
            ->timeout(15)
            ->get('https://openidconnect.googleapis.com/v1/userinfo')
            ->throw()
            ->json();
    }
}
