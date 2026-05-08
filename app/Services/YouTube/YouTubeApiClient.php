<?php

namespace App\Services\YouTube;

use App\Models\YouTube\YouTubeAccount;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class YouTubeApiClient
{
    public function __construct(private GoogleOAuthService $oauth)
    {
    }

    public function data(YouTubeAccount $account): PendingRequest
    {
        return Http::baseUrl('https://www.googleapis.com/youtube/v3')
            ->withToken($this->oauth->accessToken($account))
            ->acceptJson()
            ->timeout(20)
            ->retry(2, 500);
    }

    public function analytics(YouTubeAccount $account): PendingRequest
    {
        return Http::baseUrl('https://youtubeanalytics.googleapis.com/v2')
            ->withToken($this->oauth->accessToken($account))
            ->acceptJson()
            ->timeout(25)
            ->retry(2, 500);
    }
}
