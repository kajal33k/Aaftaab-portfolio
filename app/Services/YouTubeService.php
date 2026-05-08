<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class YouTubeService
{
    private $apiKey;
    private $useApiKey;

    public function __construct()
    {
        $this->apiKey = config('services.youtube.api_key');
        $this->useApiKey = !empty($this->apiKey);
    }

    /**
     * Extract YouTube video ID from URL or use as-is if already an ID
     */
    private function extractVideoId($url)
    {
        // If it's already a video ID (11 characters, alphanumeric with - and _)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', trim($url))) {
            return trim($url);
        }

        // Try various YouTube URL formats
        $patterns = [
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/v\/([a-zA-Z0-9_-]{11})/',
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
    private function getThumbnailUrl($videoId)
    {
        return "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
    }

    /**
     * Fetch metadata using YouTube Data API v3 (requires API key)
     */
    private function fetchMetadataWithApi($videoId)
    {
        try {
            $response = Http::timeout(10)->get('https://www.googleapis.com/youtube/v3/videos', [
                'id' => $videoId,
                'part' => 'snippet,contentDetails,statistics',
                'key' => $this->apiKey,
            ]);

            if (!$response->successful()) {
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
                'thumbnail_url' => $this->getThumbnailUrl($videoId),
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
        } catch (\Exception $e) {
            \Log::error('YouTube API Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Fetch metadata using oEmbed (no API key needed)
     */
    private function fetchMetadataWithOembed($videoId)
    {
        try {
            $oembedUrl = "https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v={$videoId}&format=json";
            
            $response = @file_get_contents($oembedUrl);
            
            if ($response === false) {
                return [
                    'video_id' => $videoId,
                    'thumbnail_url' => $this->getThumbnailUrl($videoId),
                    'title' => 'YouTube Video',
                ];
            }

            $data = json_decode($response, true);
            
            if (!$data) {
                return null;
            }

            return [
                'video_id' => $videoId,
                'title' => $data['title'] ?? 'YouTube Video',
                'thumbnail_url' => $this->getThumbnailUrl($videoId),
                'channel' => $data['author_name'] ?? '',
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Extract metadata from YouTube URL
     * Uses API key if available, falls back to oEmbed
     */
    public function extractMetadata($youtubeUrl)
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
    public function getEmbedUrl($videoId)
    {
        return "https://www.youtube.com/embed/{$videoId}";
    }

    /**
     * Verify if a URL is a valid YouTube URL
     */
    public function isValidYouTubeUrl($url)
    {
        return $this->extractVideoId($url) !== null;
    }

    /**
     * Check if API key is configured
     */
    public function hasApiKey()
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
