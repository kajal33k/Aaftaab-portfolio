<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\YouTubeChannelResource;
use App\Http\Resources\YouTubeVideoResource;
use App\Jobs\SyncYouTubeChannelJob;
use App\Models\YouTube\YouTubeChannel;
use App\Models\YouTube\YouTubeVideo;
use App\Repositories\YouTubeRepository;
use Illuminate\Http\Request;

class YouTubeApiController extends Controller
{
    public function dashboard(Request $request, YouTubeRepository $repository)
    {
        return response()->json($repository->dashboard($request->user()));
    }

    public function channels(Request $request)
    {
        return YouTubeChannelResource::collection(
            YouTubeChannel::where('user_id', $request->user()->id)->latest()->paginate(15)
        );
    }

    public function videos(Request $request)
    {
        $query = YouTubeVideo::whereHas('channel', fn ($channel) => $channel->where('user_id', $request->user()->id))
            ->when($request->filled('search'), fn ($videos) => $videos->where('title', 'like', '%'.$request->string('search').'%'))
            ->when($request->boolean('shorts'), fn ($videos) => $videos->where('is_short', true))
            ->latest('published_at');

        return YouTubeVideoResource::collection($query->paginate(20));
    }

    public function sync(Request $request, YouTubeChannel $channel)
    {
        abort_unless($channel->user_id === $request->user()->id, 403);
        SyncYouTubeChannelJob::dispatch($channel->id);

        return response()->json(['message' => 'Sync queued.']);
    }
}
