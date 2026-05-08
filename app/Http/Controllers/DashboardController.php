<?php

namespace App\Http\Controllers;

use App\Models\FeaturedVideo;
use App\Models\HomePageLink;
use App\Models\HomePageSetting;
use App\Models\ShortClip;
use App\Models\Song;
use App\Models\Testimonial;
use Illuminate\Http\Request;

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
        $youtube_url = $request->input('youtube_url');
        
        if (!$youtube_url) {
            return response()->json(['success' => false, 'message' => 'YouTube URL required']);
        }

        try {
            $youtubeService = new \App\Services\YouTubeService();
            $metadata = $youtubeService->extractMetadata($youtube_url);
            
            if (!$metadata) {
                return response()->json(['success' => false, 'message' => 'Could not extract YouTube metadata']);
            }

            // Create new song with YouTube metadata
            $song = Song::create([
                'title' => $metadata['title'] ?? 'New Song',
                'category' => 'YouTube',
                'song_url' => $youtube_url,
                'image_url' => $metadata['thumbnail_url'] ?? '',
                'youtube_video_id' => $metadata['video_id'] ?? null,
                'youtube_thumbnail_url' => $metadata['thumbnail_url'] ?? null,
                'youtube_title' => $metadata['title'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Song added successfully!',
                'song' => $song
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}
