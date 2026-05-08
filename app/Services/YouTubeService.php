<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class YouTubeService
{
    private ?string $apiKey;
    private bool $useApiKey;

    public function __construct()
    {
        $this->apiKey = config('services.youtube.api_key');
        $this->useApiKey = !empty($this->apiKey);
    }

    /**
     * Extract YouTube video ID from URL or use as-is if already an ID
     */
    public function extractVideoId(string $url): ?string
    {
        $url = trim($url);

        // If it's already a video ID (11 characters, alphanumeric with - and _)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $url)) {
            return $url;
        }

        // Try various YouTube URL formats
        $patterns = [
            '/(?:youtube\.com\/watch\?.*v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/v\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
        }

        return null;
    }

    /**
     * Get standard YouTube thumbnail URL
     */
    private function getThumbnailUrl(string $videoId): string
    {
        return "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
    }

    /**
     * Fetch metadata using YouTube Data API v3 (requires API key)
     */
    private function fetchMetadataWithApi(string $videoId): ?array
    {
        try {
            $response = Http::timeout(10)->get('https://www.googleapis.com/youtube/v3/videos', [
                'id' => $videoId,
                'part' => 'snippet,contentDetails,statistics',
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                Log::warning('YouTube API request failed.', [
                    'video_id' => $videoId,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);

                return null;
            }

            $data = $response->json();

            if (empty($data['items'])) {
                return null;
            }

            $video = $data['items'][0];
            $snippet = $video['snippet'] ?? [];
            $contentDetails = $video['contentDetails'] ?? [];
            $statistics = $video['statistics'] ?? [];

            return [
                'video_id' => $videoId,
                'title' => $snippet['title'] ?? 'YouTube Video',
                'description' => $snippet['description'] ?? '',
                'thumbnail_url' => $snippet['thumbnails']['maxres']['url']
                    ?? $snippet['thumbnails']['high']['url']
                    ?? $this->getThumbnailUrl($videoId),
                'embed_url' => $this->getEmbedUrl($videoId),
                'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
                'channel' => $snippet['channelTitle'] ?? '',
                'channel_id' => $snippet['channelId'] ?? '',
                'published_at' => $snippet['publishedAt'] ?? '',
                'duration' => $contentDetails['duration'] ?? '',
                'view_count' => $statistics['viewCount'] ?? '0',
                'like_count' => $statistics['likeCount'] ?? '0',
                'comment_count' => $statistics['commentCount'] ?? '0',
                'tags' => $snippet['tags'] ?? [],
                'category_id' => $snippet['categoryId'] ?? '',
            ];
        } catch (Throwable $e) {
            Log::error('YouTube API error.', [
                'video_id' => $videoId,
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Fetch metadata using oEmbed (no API key needed)
     */
    private function fetchMetadataWithOembed(string $videoId): array
    {
        try {
            $response = Http::timeout(8)->get('https://www.youtube.com/oembed', [
                'url' => "https://www.youtube.com/watch?v={$videoId}",
                'format' => 'json',
            ]);

            if (!$response->successful()) {
                Log::warning('YouTube oEmbed request failed.', [
                    'video_id' => $videoId,
                    'status' => $response->status(),
                ]);

                return $this->fallbackMetadata($videoId);
            }

            $data = $response->json();

            return [
                'video_id' => $videoId,
                'title' => $data['title'] ?? 'YouTube Video',
                'thumbnail_url' => $data['thumbnail_url'] ?? $this->getThumbnailUrl($videoId),
                'embed_url' => $this->getEmbedUrl($videoId),
                'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
                'channel' => $data['author_name'] ?? '',
            ];
        } catch (Throwable $e) {
            Log::error('YouTube oEmbed error.', [
                'video_id' => $videoId,
                'message' => $e->getMessage(),
            ]);

            return $this->fallbackMetadata($videoId);
        }
    }

    private function fallbackMetadata(string $videoId): array
    {
        return [
            'video_id' => $videoId,
            'title' => 'YouTube Video',
            'thumbnail_url' => $this->getThumbnailUrl($videoId),
            'embed_url' => $this->getEmbedUrl($videoId),
            'watch_url' => "https://www.youtube.com/watch?v={$videoId}",
        ];
    }

    /**
     * Extract metadata from YouTube URL
     * Uses API key if available, falls back to oEmbed
     */
    public function extractMetadata(string $youtubeUrl): ?array
    {
        $videoId = $this->extractVideoId($youtubeUrl);
        
        if (!$videoId) {
            return null;
        }

        // Try API first if key is available
        if ($this->useApiKey) {
            $metadata = $this->fetchMetadataWithApi($videoId);
            if ($metadata) {
                return $metadata;
            }
        }

        // Fallback to oEmbed
        return $this->fetchMetadataWithOembed($videoId);
    }

    /**
     * Get embed URL from video ID
     */
    public function getEmbedUrl(string $videoId): string
    {
        return "https://www.youtube.com/embed/{$videoId}";
    }

    /**
     * Verify if a URL is a valid YouTube URL
     */
    public function isValidYouTubeUrl(string $url): bool
    {
        return $this->extractVideoId($url) !== null;
    }

    /**
     * Check if API key is configured
     */
    public function hasApiKey(): bool
    {
        return $this->useApiKey;
    }

    /**
     * Get channel info using API
     */
    public function getChannelInfo($channelId)
    {
        if (!$this->useApiKey) {
            return null;
        }

        try {
            $response = Http::timeout(10)->get('https://www.googleapis.com/youtube/v3/channels', [
                'id' => $channelId,
                'part' => 'snippet,statistics,brandingSettings',
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();
            
            if (empty($data['items'])) {
                return null;
            }

            $channel = $data['items'][0];
            
            return [
                'channel_id' => $channelId,
                'title' => $channel['snippet']['title'] ?? '',
                'description' => $channel['snippet']['description'] ?? '',
                'thumbnail' => $channel['snippet']['thumbnails']['high']['url'] ?? '',
                'subscriber_count' => $channel['statistics']['subscriberCount'] ?? '0',
                'view_count' => $channel['statistics']['viewCount'] ?? '0',
                'video_count' => $channel['statistics']['videoCount'] ?? '0',
            ];
        } catch (\Exception $e) {
            \Log::error('YouTube Channel API Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Search videos by query
     */
    public function searchVideos($query, $maxResults = 10)
    {
        if (!$this->useApiKey) {
            return null;
        }

        try {
            $response = Http::timeout(10)->get('https://www.googleapis.com/youtube/v3/search', [
                'q' => $query,
                'part' => 'snippet',
                'maxResults' => $maxResults,
                'type' => 'video',
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();
            $results = [];

            foreach ($data['items'] ?? [] as $item) {
                $videoId = $item['id']['videoId'] ?? null;
                if ($videoId) {
                    $results[] = [
                        'video_id' => $videoId,
                        'title' => $item['snippet']['title'] ?? '',
                        'description' => $item['snippet']['description'] ?? '',
                        'thumbnail_url' => $item['snippet']['thumbnails']['medium']['url'] ?? $this->getThumbnailUrl($videoId),
                        'channel' => $item['snippet']['channelTitle'] ?? '',
                    ];
                }
            }

            return $results;
        } catch (\Exception $e) {
            \Log::error('YouTube Search API Error: ' . $e->getMessage());
            return null;
        }
    }
}
