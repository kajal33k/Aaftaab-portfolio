<?php

namespace App\Services\YouTube;

use App\Models\User;
use App\Models\YouTube\SyncLog;
use App\Models\YouTube\YouTubeAccount;
use App\Models\YouTube\YouTubeChannel;
use App\Models\YouTube\YouTubeVideo;
use App\Support\YouTubeUrlParser;
use Carbon\CarbonInterval;
use Illuminate\Support\Carbon;
use Illuminate\Support\Arr;
use RuntimeException;

class YouTubeSyncService
{
    public function __construct(private YouTubeApiClient $client)
    {
    }

    public function resolveAndSyncChannel(User $user, YouTubeAccount $account, string $input): YouTubeChannel
    {
        $params = ['part' => 'snippet,statistics,brandingSettings,contentDetails'];

        if ($channelId = YouTubeUrlParser::channelId($input)) {
            $params['id'] = $channelId;
        } elseif ($handle = YouTubeUrlParser::handle($input)) {
            $params['forHandle'] = ltrim($handle, '@');
        } elseif ($videoId = YouTubeUrlParser::videoId($input)) {
            $video = $this->client->data($account)->get('/videos', [
                'part' => 'snippet',
                'id' => $videoId,
            ])->throw()->json('items.0');

            $params['id'] = data_get($video, 'snippet.channelId');
        } else {
            throw new RuntimeException('Enter a valid channel URL, handle, video URL, Shorts URL, or channel ID.');
        }

        $item = $this->client->data($account)->get('/channels', $params)->throw()->json('items.0');

        if (! $item) {
            throw new RuntimeException('No YouTube channel was found for this input.');
        }

        return $this->storeChannel($user, $account, $item);
    }

    public function syncChannelById(YouTubeChannel $channel): YouTubeChannel
    {
        $account = $channel->account;
        $item = $this->client->data($account)->get('/channels', [
            'part' => 'snippet,statistics,brandingSettings,contentDetails',
            'id' => $channel->channel_id,
        ])->throw()->json('items.0');

        return $this->storeChannel($channel->user, $account, $item);
    }

    public function syncUploads(YouTubeChannel $channel, int $maxPages = 4): int
    {
        $processed = 0;
        $pageToken = null;

        for ($page = 0; $page < $maxPages; $page++) {
            $playlist = $this->client->data($channel->account)->get('/playlistItems', array_filter([
                'part' => 'contentDetails',
                'playlistId' => $channel->upload_playlist_id,
                'maxResults' => 50,
                'pageToken' => $pageToken,
            ]))->throw()->json();

            $videoIds = collect($playlist['items'] ?? [])
                ->pluck('contentDetails.videoId')
                ->filter()
                ->values()
                ->all();

            if ($videoIds) {
                $processed += $this->syncVideos($channel, $videoIds);
            }

            $pageToken = $playlist['nextPageToken'] ?? null;

            if (! $pageToken) {
                break;
            }
        }

        return $processed;
    }

    public function syncVideos(YouTubeChannel $channel, array $videoIds): int
    {
        $items = $this->client->data($channel->account)->get('/videos', [
            'part' => 'snippet,contentDetails,statistics,status,topicDetails,liveStreamingDetails',
            'id' => implode(',', $videoIds),
            'maxResults' => 50,
        ])->throw()->json('items', []);

        foreach ($items as $item) {
            $duration = data_get($item, 'contentDetails.duration');
            $durationSeconds = $this->durationToSeconds($duration);

            YouTubeVideo::updateOrCreate(
                ['video_id' => $item['id']],
                [
                    'youtube_channel_id' => $channel->id,
                    'title' => data_get($item, 'snippet.title', 'Untitled video'),
                    'description' => data_get($item, 'snippet.description'),
                    'tags' => data_get($item, 'snippet.tags', []),
                    'category_id' => data_get($item, 'snippet.categoryId'),
                    'published_at' => data_get($item, 'snippet.publishedAt'),
                    'duration' => $duration,
                    'duration_seconds' => $durationSeconds,
                    'default_language' => data_get($item, 'snippet.defaultLanguage'),
                    'has_captions' => data_get($item, 'contentDetails.caption') === 'true',
                    'thumbnail_urls' => data_get($item, 'snippet.thumbnails', []),
                    'view_count' => (int) data_get($item, 'statistics.viewCount', 0),
                    'like_count' => (int) data_get($item, 'statistics.likeCount', 0),
                    'comment_count' => (int) data_get($item, 'statistics.commentCount', 0),
                    'privacy_status' => data_get($item, 'status.privacyStatus'),
                    'embeddable' => (bool) data_get($item, 'status.embeddable', false),
                    'topic_categories' => data_get($item, 'topicDetails.topicCategories', []),
                    'region_restrictions' => data_get($item, 'contentDetails.regionRestriction', []),
                    'live_broadcast_content' => data_get($item, 'snippet.liveBroadcastContent'),
                    'video_url' => 'https://www.youtube.com/watch?v='.$item['id'],
                    'is_short' => $durationSeconds > 0 && $durationSeconds <= 60,
                    'raw_payload' => $item,
                    'last_synced_at' => now(),
                ]
            );
        }

        return count($items);
    }

    public function syncAnalytics(YouTubeChannel $channel, string $startDate = '-30 days', string $endDate = 'today'): int
    {
        $response = $this->client->analytics($channel->account)->get('/reports', [
            'ids' => 'channel=='.$channel->channel_id,
            'startDate' => Carbon::parse($startDate)->toDateString(),
            'endDate' => Carbon::parse($endDate)->toDateString(),
            'metrics' => 'views,estimatedMinutesWatched,likes,comments,subscribersGained,averageViewDuration',
            'dimensions' => 'day,video',
            'sort' => 'day',
            'maxResults' => 200,
        ])->throw()->json();

        $headers = collect($response['columnHeaders'] ?? [])->pluck('name')->all();
        $count = 0;

        foreach ($response['rows'] ?? [] as $row) {
            $data = array_combine($headers, $row);
            $video = YouTubeVideo::where('video_id', $data['video'] ?? null)->first();

            if (! $video) {
                continue;
            }

            $views = (int) ($data['views'] ?? 0);
            $likes = (int) ($data['likes'] ?? 0);
            $comments = (int) ($data['comments'] ?? 0);

            $video->analytics()->updateOrCreate(
                ['metric_date' => $data['day']],
                [
                    'youtube_channel_id' => $channel->id,
                    'views' => $views,
                    'estimated_minutes_watched' => (int) ($data['estimatedMinutesWatched'] ?? 0),
                    'likes' => $likes,
                    'comments' => $comments,
                    'subscribers_gained' => (int) ($data['subscribersGained'] ?? 0),
                    'average_view_duration' => (float) ($data['averageViewDuration'] ?? 0),
                    'engagement_rate' => $views > 0 ? round((($likes + $comments) / $views) * 100, 4) : 0,
                    'raw_payload' => $data,
                ]
            );

            $count++;
        }

        return $count;
    }

    public function log(YouTubeChannel $channel, string $type, string $status, array $context = []): SyncLog
    {
        return SyncLog::create([
            'user_id' => $channel->user_id,
            'youtube_channel_id' => $channel->id,
            'type' => $type,
            'status' => $status,
            'processed_count' => $context['processed_count'] ?? 0,
            'message' => $context['message'] ?? null,
            'context' => Arr::except($context, ['message']),
            'started_at' => $context['started_at'] ?? now(),
            'finished_at' => now(),
        ]);
    }

    private function storeChannel(User $user, YouTubeAccount $account, array $item): YouTubeChannel
    {
        return YouTubeChannel::updateOrCreate(
            ['channel_id' => $item['id']],
            [
                'youtube_account_id' => $account->id,
                'user_id' => $user->id,
                'title' => data_get($item, 'snippet.title'),
                'handle' => data_get($item, 'snippet.customUrl'),
                'description' => data_get($item, 'snippet.description'),
                'country' => data_get($item, 'snippet.country'),
                'keywords' => data_get($item, 'brandingSettings.channel.keywords'),
                'profile_image_url' => data_get($item, 'snippet.thumbnails.high.url'),
                'banner_image_url' => data_get($item, 'brandingSettings.image.bannerExternalUrl'),
                'upload_playlist_id' => data_get($item, 'contentDetails.relatedPlaylists.uploads'),
                'subscriber_count' => (int) data_get($item, 'statistics.subscriberCount', 0),
                'view_count' => (int) data_get($item, 'statistics.viewCount', 0),
                'video_count' => (int) data_get($item, 'statistics.videoCount', 0),
                'raw_payload' => $item,
                'last_synced_at' => now(),
            ]
        );
    }

    private function durationToSeconds(?string $duration): int
    {
        if (! $duration) {
            return 0;
        }

        try {
            return CarbonInterval::make($duration)->totalSeconds;
        } catch (\Throwable) {
            return 0;
        }
    }
}
