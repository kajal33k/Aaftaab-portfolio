# YouTube API Service - Quick Reference

## Installation Steps (Short Version)

### 1. Get API Key

- Go to https://console.cloud.google.com/
- Create new project
- Enable "YouTube Data API v3"
- Create API Key in Credentials
- Copy the key

### 2. Add to Laravel .env

```
YOUTUBE_API_KEY=YOUR_API_KEY_HERE
```

### 3. Done! Use the Service

---

## API Methods Reference

### 1. Extract Video Metadata (Most Used)

```php
$youtube = new \App\Services\YouTubeService();
$metadata = $youtube->extractMetadata('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
```

**Returns** (with API key):

```php
[
    'video_id' => 'dQw4w9WgXcQ',
    'title' => 'Video Title',
    'description' => 'Full description text...',
    'thumbnail_url' => 'https://img.youtube.com/vi/...',
    'channel' => 'Channel Name',
    'channel_id' => 'UCxxxxx',
    'published_at' => '2024-01-15T10:30:00Z',
    'duration' => 'PT3M33S',        // ISO 8601 format
    'view_count' => '1200000',
    'like_count' => '50000',
    'comment_count' => '5000',
    'tags' => ['tag1', 'tag2'],
    'category_id' => '10',          // Music = 10
]
```

**Accepts**:

- Full URL: `https://www.youtube.com/watch?v=ID`
- Short URL: `https://youtu.be/ID`
- Embed URL: `https://www.youtube.com/embed/ID`
- Video ID directly: `dQw4w9WgXcQ`

---

### 2. Get Channel Information

```php
$channel = $youtube->getChannelInfo('UCxxxxxxxxxxxxx');
```

**Returns**:

```php
[
    'channel_id' => 'UCxxxxxxxxxxxxx',
    'title' => 'Channel Name',
    'description' => 'Channel description...',
    'thumbnail' => 'https://yt3.ggpht.com/...',
    'subscriber_count' => '5000000',
    'view_count' => '100000000',
    'video_count' => '250',
]
```

---

### 3. Search Videos

```php
$results = $youtube->searchVideos('query text', 10);
```

**Parameters**:

- `$query` (string): Search term (e.g., "Ravi Aftaab songs")
- `$maxResults` (int): 1-50, default 10

**Returns**: Array of videos

```php
[
    [
        'video_id' => 'xxxxx',
        'title' => 'Song Title',
        'description' => 'Description...',
        'thumbnail_url' => 'https://...',
        'channel' => 'Artist Name',
    ],
    // ... more results
]
```

---

### 4. Get Embed URL

```php
$embedUrl = $youtube->getEmbedUrl('dQw4w9WgXcQ');
// Returns: https://www.youtube.com/embed/dQw4w9WgXcQ
```

---

### 5. Validate YouTube URL

```php
if ($youtube->isValidYouTubeUrl('https://www.youtube.com/watch?v=ID')) {
    echo "Valid YouTube URL";
}
```

---

### 6. Check If API Key Configured

```php
if ($youtube->hasApiKey()) {
    echo "Full API features available";
} else {
    echo "Using basic oEmbed (no API key)";
}
```

---

## Usage in Dashboard Controller

### Current Implementation

```php
public function fetchYoutube(Request $request)
{
    $youtube_url = $request->input('youtube_url');

    try {
        $youtubeService = new \App\Services\YouTubeService();
        $metadata = $youtubeService->extractMetadata($youtube_url);

        if (!$metadata) {
            return response()->json(['success' => false]);
        }

        $song = Song::create([
            'title' => $metadata['title'],
            'category' => 'YouTube',
            'song_url' => $youtube_url,
            'image_url' => $metadata['thumbnail_url'],
            'youtube_video_id' => $metadata['video_id'],
            'youtube_thumbnail_url' => $metadata['thumbnail_url'],
            'youtube_title' => $metadata['title'],
        ]);

        return response()->json(['success' => true, 'song' => $song]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
}
```

---

## Advanced Usage Examples

### Store More Metadata

```php
// In Song model migration, add columns:
$table->text('description')->nullable();
$table->bigInteger('view_count')->nullable();
$table->bigInteger('like_count')->nullable();
$table->string('channel_id')->nullable();

// Then in controller:
$song = Song::create([
    'title' => $metadata['title'],
    'description' => $metadata['description'],
    'view_count' => (int)$metadata['view_count'],
    'like_count' => (int)$metadata['like_count'],
    'channel_id' => $metadata['channel_id'],
    // ... other fields
]);
```

### Cache Metadata

```php
$cacheKey = "youtube_metadata_{$videoId}";
$metadata = \Cache::remember($cacheKey, now()->addDays(30), function () use ($youtube_url) {
    return (new YouTubeService())->extractMetadata($youtube_url);
});
```

### Search and Autocomplete

```php
// In controller:
$query = $request->input('search');
$results = (new YouTubeService())->searchVideos($query, 5);
return response()->json($results);
```

Then use in frontend with autocomplete library (Alpine.js, Vue.js, etc.)

---

## Quota Estimation

| Operation        | Units Used | Daily Limit | Requests/Day |
| ---------------- | ---------- | ----------- | ------------ |
| Get Video Info   | 1          | 10,000      | 10,000       |
| Search Videos    | 100        | 10,000      | 100          |
| Get Channel Info | 1          | 10,000      | 10,000       |

**Best Practice**: Cache results to reduce API calls

---

## Debugging

### Check if API Key is Set

```bash
php artisan tinker
```

```php
echo config('services.youtube.api_key');
```

### Test with Tinker

```php
$youtube = new \App\Services\YouTubeService();
if ($youtube->hasApiKey()) {
    echo "API key configured!";
} else {
    echo "No API key - using basic oEmbed";
}

$metadata = $youtube->extractMetadata('https://www.youtube.com/watch?v=dQw4w9WgXcQ');
dd($metadata);
```

### Check Laravel Logs

```bash
tail -f storage/logs/laravel.log
```

---

## Common Errors

| Error                      | Solution                                                         |
| -------------------------- | ---------------------------------------------------------------- |
| "API key not valid"        | Check YOUTUBE_API_KEY in .env file                               |
| "403 Forbidden"            | API might be restricted. Check Google Cloud Console restrictions |
| "Quota exceeded"           | Wait 24 hours or upgrade billing                                 |
| "Video not found"          | Video may be private, age-restricted, or deleted                 |
| Empty metadata without API | That's normal - oEmbed returns less data                         |

---

## Performance Tips

1. **Cache Results**: Store metadata in database or cache
2. **Async Processing**: Use jobs for API calls
3. **Rate Limiting**: Implement request throttling
4. **Lazy Loading**: Only fetch metadata when needed

---

**All methods include error handling and fallbacks!**
