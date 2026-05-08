# YouTube Data API v3 Integration Guide

## Step 1: Create Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Click **Create Project** (top left, next to "Google Cloud" logo)
3. Enter project name: `Ravi Aaftaab Portfolio`
4. Click **Create**
5. Wait for project to be created, then select it

## Step 2: Enable YouTube Data API v3

1. In Google Cloud Console, go to **APIs & Services** > **Library**
2. Search for **"YouTube Data API v3"**
3. Click on **YouTube Data API v3**
4. Click **ENABLE**
5. Wait for it to process

## Step 3: Create API Key

### Option A: Public API Key (Easiest for Development)

1. Go to **APIs & Services** > **Credentials**
2. Click **+ CREATE CREDENTIALS** > **API Key**
3. Copy the generated API key
4. Click **Close**

### Option B: OAuth 2.0 (For Production with User Authentication)

1. Go to **APIs & Services** > **Credentials**
2. Click **+ CREATE CREDENTIALS** > **OAuth client ID**
3. Select **Application type: Web application**
4. Add authorized redirect URIs:
    - `http://localhost/oauth-callback`
    - `https://yoursite.com/oauth-callback`
5. Click **Create**
6. Copy Client ID and Client Secret

## Step 4: Add API Key to Laravel

### Method 1: Environment Variable (Recommended)

1. Open `.env` file in your portfolio project:

```
YOUTUBE_API_KEY=your_api_key_here
```

2. Open `config/services.php` and add:

```php
'youtube' => [
    'api_key' => env('YOUTUBE_API_KEY'),
],
```

### Method 2: Direct Configuration

1. Add to `config/app.php`:

```php
'youtube' => [
    'api_key' => 'your_api_key_here',
],
```

## Step 5: Test the Integration

Run this command in your project directory:

```bash
php artisan tinker
```

Then in the Tinker shell:

```php
$youtube = new \App\Services\YouTubeService();

// Test with a video URL
$metadata = $youtube->extractMetadata('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
dd($metadata);
```

Expected output with API key:

```
Array [
  'video_id' => 'dQw4w9WgXcQ'
  'title' => 'Rick Astley - Never Gonna Give You Up'
  'description' => '...'
  'channel' => 'Rick Astley'
  'view_count' => '1200000000'
  'like_count' => '12000000'
  ...
]
```

## Step 6: Update Dashboard to Use API Key Features

The updated `YouTubeService.php` now includes:

### A. Video Metadata with API Key

```php
$youtube = new YouTubeService();
$metadata = $youtube->extractMetadata('https://www.youtube.com/watch?v=VIDEO_ID');
// Returns: title, description, channel, view_count, duration, tags, etc.
```

### B. Get Channel Information

```php
$channelInfo = $youtube->getChannelInfo('UC...');
// Returns: channel title, description, subscriber_count, video_count, etc.
```

### C. Search Videos

```php
$videos = $youtube->searchVideos('your song name', 10);
// Returns: array of 10 matching videos with metadata
```

## Step 7: API Quota & Rate Limits

**YouTube Data API v3 Quota:**

- Free tier: 10,000 units per day
- Each API call uses quota units:
    - `videos.list` = 1 unit per video
    - `search.list` = 100 units per search
    - `channels.list` = 1 unit per channel

**Monitoring:**

1. Go to **APIs & Services** > **Credentials**
2. Click on your API key
3. Go to **API restrictions** tab
4. Set HTTP referrers to restrict to your domain

**To check quota usage:**

1. Go to **APIs & Services** > **Dashboard**
2. Look at "YouTube Data API v3" quota chart

## Step 8: Update Dashboard Controller (Optional)

If you want to fetch more metadata automatically:

```php
public function fetchYoutube(Request $request)
{
    $youtube_url = $request->input('youtube_url');

    try {
        $youtubeService = new \App\Services\YouTubeService();
        $metadata = $youtubeService->extractMetadata($youtube_url);

        if (!$metadata) {
            return response()->json(['success' => false, 'message' => 'Invalid URL']);
        }

        // Now you have extended metadata from API
        $song = Song::create([
            'title' => $metadata['title'] ?? 'New Song',
            'category' => 'YouTube',
            'song_url' => $youtube_url,
            'image_url' => $metadata['thumbnail_url'],
            'youtube_video_id' => $metadata['video_id'],
            'youtube_thumbnail_url' => $metadata['thumbnail_url'],
            'youtube_title' => $metadata['title'],
            'description' => $metadata['description'] ?? null, // Add this field if needed
            'view_count' => $metadata['view_count'] ?? null,  // Add this field if needed
        ]);

        return response()->json(['success' => true, 'song' => $song]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
```

## Step 9: Error Handling

The service gracefully handles:

- **No API key**: Falls back to oEmbed (basic info only)
- **Invalid video ID**: Returns null
- **API errors**: Logs error and falls back to oEmbed
- **Timeout**: 10-second timeout on all requests

## Troubleshooting

| Issue               | Solution                                                     |
| ------------------- | ------------------------------------------------------------ |
| API key not found   | Check `.env` file for `YOUTUBE_API_KEY`                      |
| 403 Forbidden error | API key may be restricted. Check API restrictions in console |
| Quota exceeded      | Wait 24 hours or upgrade to paid plan                        |
| Video not found     | Check if video exists (may be age-restricted or deleted)     |
| Slow response       | Use caching: store metadata in database to reduce API calls  |

## Step 10: Add Caching (Recommended)

To avoid hitting API limits, cache results:

```php
public function fetchYoutube(Request $request)
{
    $youtube_url = $request->input('youtube_url');
    $videoId = new YouTubeService()->extractVideoId($youtube_url);

    $cacheKey = "youtube_metadata_{$videoId}";

    // Check cache first (30 days)
    $metadata = \Cache::remember($cacheKey, now()->addDays(30), function () use ($youtube_url) {
        return (new YouTubeService())->extractMetadata($youtube_url);
    });

    // Rest of your code...
}
```

## Advanced Features

### Get Upload Playlist

```php
// Add this method to YouTubeService
public function getChannelUploads($channelId, $maxResults = 10)
{
    $response = Http::get('https://www.googleapis.com/youtube/v3/search', [
        'channelId' => $channelId,
        'part' => 'snippet',
        'maxResults' => $maxResults,
        'type' => 'video',
        'order' => 'date',
        'key' => $this->apiKey,
    ]);
    // Returns latest uploads from channel
}
```

### Get Video Statistics Over Time

Track view counts, likes, etc. by storing historical data in a separate table.

## Billing

- **Free tier**: 10,000 units/day (usually enough for small projects)
- **Paid tier**: Available if you need more quota
- To enable paid tier: Go to **Billing** in Google Cloud Console

---

**Your service is now ready to use both with and without an API key!**
