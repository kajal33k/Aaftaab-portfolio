<?php

namespace App\Http\Controllers;

use App\Models\FeaturedVideo;
use App\Models\HomePageLink;
use App\Models\HomePageSetting;
use App\Models\ShortClip;
use App\Models\Song;
use App\Models\Testimonial;
use App\Services\YouTubeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $homepage = HomePageSetting::first();
        $featuredVideos = FeaturedVideo::all();
        $shorts = ShortClip::all();
        $songs = Song::all();
        $testimonials = Testimonial::all();
        $listenLinks = HomePageLink::where('type', 'listen')->get();
        $followLinks = HomePageLink::where('type', 'follow')->get();

        return view('dashboard', compact(
            'homepage',
            'featuredVideos',
            'shorts',
            'songs',
            'testimonials',
            'listenLinks',
            'followLinks'
        ));
    }

    public function update(Request $request)
    {
        $homepage = HomePageSetting::first();
        if (! $homepage) {
            $homepage = HomePageSetting::create([]);
        }

        $homepage->update($request->only([
            'hero_name',
            'hero_highlight',
            'hero_tagline',
            'hero_description',
            'subscribers',
            'total_views',
            'total_songs',
            'youtube_url',
            'spotify_url',
            'latest_release_url',
            'notify_url',
            'upcoming_title',
            'upcoming_subtitle',
            'about_title',
            'about_text',
            'listen_title',
        ]));

        $this->syncItems($request->input('featured_videos', []), FeaturedVideo::class);
        $this->syncItems($request->input('shorts', []), ShortClip::class);
        $this->syncItems($request->input('songs', []), Song::class);
        $this->syncItems($request->input('testimonials', []), Testimonial::class);
        $this->syncLinks($request->input('listen_links', []), 'listen');
        $this->syncLinks($request->input('follow_links', []), 'follow');

        return redirect()->route('dashboard')->with('success', 'Homepage content updated.');
    }

    private function syncItems(array $items, string $model)
    {
        $existingIds = [];

        foreach ($items as $itemData) {
            $itemData = array_filter($itemData, fn($value) => $value !== null && $value !== '');

            if (empty($itemData)) {
                continue;
            }

            if (! empty($itemData['id'])) {
                $item = $model::find($itemData['id']);
                if ($item) {
                    $item->update($itemData);
                    $existingIds[] = $item->id;
                }
            } else {
                $item = $model::create($itemData);
                $existingIds[] = $item->id;
            }
        }

        $model::whereNotIn('id', $existingIds)->delete();
    }

    private function syncLinks(array $items, string $type)
    {
        $existingIds = [];

        foreach ($items as $itemData) {
            $itemData = array_filter($itemData, fn($value) => $value !== null && $value !== '');
            $itemData['type'] = $type;

            if (empty($itemData)) {
                continue;
            }

            if (! empty($itemData['id'])) {
                $item = HomePageLink::find($itemData['id']);
                if ($item) {
                    $item->update($itemData);
                    $existingIds[] = $item->id;
                }
            } else {
                $item = HomePageLink::create($itemData);
                $existingIds[] = $item->id;
            }
        }

        HomePageLink::where('type', $type)
            ->whereNotIn('id', $existingIds)
            ->delete();
    }

    public function fetchYoutube(Request $request)
    {
        $validated = $request->validate([
            'youtube_url' => ['required', 'string', 'max:255'],
            'song_title' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $youtubeService = new YouTubeService();
            $metadata = $youtubeService->extractMetadata($validated['youtube_url']);
            
            if (!$metadata) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please enter a valid YouTube URL, short URL, Shorts URL, embed URL, or 11-character video ID.',
                ], 422);
            }

            $title = $validated['song_title'] ?: ($metadata['title'] ?? 'YouTube Video');

            $song = Song::create([
                'title' => $title,
                'category' => 'YouTube',
                'song_url' => $metadata['watch_url'] ?? $validated['youtube_url'],
                'image_url' => $metadata['thumbnail_url'] ?? '',
                'youtube_video_id' => $metadata['video_id'] ?? null,
                'youtube_thumbnail_url' => $metadata['thumbnail_url'] ?? null,
                'youtube_title' => $metadata['title'] ?? $title,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Song added successfully.',
                'metadata' => $metadata,
                'song' => $song,
                'api_key_configured' => $youtubeService->hasApiKey(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Dashboard YouTube fetch failed.', [
                'message' => $e->getMessage(),
                'youtube_url' => $validated['youtube_url'] ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch this video right now. Please try again in a moment.',
            ], 500);
        }
    }
}
