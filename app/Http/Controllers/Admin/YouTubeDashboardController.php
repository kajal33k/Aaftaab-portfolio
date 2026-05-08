<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConnectYouTubeChannelRequest;
use App\Jobs\SyncYouTubeChannelJob;
use App\Models\YouTube\YouTubeAccount;
use App\Models\YouTube\YouTubeChannel;
use App\Repositories\YouTubeRepository;
use App\Services\YouTube\GoogleOAuthService;
use App\Services\YouTube\YouTubeSyncService;
use Illuminate\Http\Request;

class YouTubeDashboardController extends Controller
{
    public function index(Request $request, YouTubeRepository $repository)
    {
        return view('admin.youtube.dashboard', [
            'stats' => $repository->dashboard($request->user()),
            'accounts' => $request->user()->youtubeAccounts()->latest()->get(),
            'syncLogs' => $request->user()->syncLogs()->with('channel')->latest()->limit(10)->get(),
        ]);
    }

    public function redirect(Request $request, GoogleOAuthService $oauth)
    {
        return redirect()->away($oauth->redirectUrl($request->user()));
    }

    public function callback(Request $request, GoogleOAuthService $oauth)
    {
        $request->validate([
            'code' => ['required', 'string'],
            'state' => ['required', 'string'],
        ]);

        $oauth->handleCallback($request->user(), $request->string('code'), $request->string('state'));

        return redirect()->route('youtube.dashboard')->with('success', 'YouTube account connected.');
    }

    public function revoke(YouTubeAccount $account, GoogleOAuthService $oauth)
    {
        abort_unless($account->user_id === auth()->id(), 403);
        $oauth->revoke($account);

        return back()->with('success', 'YouTube access revoked.');
    }

    public function storeChannel(ConnectYouTubeChannelRequest $request, YouTubeSyncService $sync)
    {
        $account = YouTubeAccount::where('user_id', $request->user()->id)->findOrFail($request->integer('youtube_account_id'));
        $channel = $sync->resolveAndSyncChannel($request->user(), $account, $request->string('channel_input'));
        SyncYouTubeChannelJob::dispatch($channel->id);

        return back()->with('success', 'Channel connected. A background sync has started.');
    }

    public function sync(YouTubeChannel $channel)
    {
        abort_unless($channel->user_id === auth()->id(), 403);
        SyncYouTubeChannelJob::dispatch($channel->id);

        return back()->with('success', 'Sync queued.');
    }
}
