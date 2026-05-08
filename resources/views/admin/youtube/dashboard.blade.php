<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YouTube Analytics Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#080808] text-white antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[292px_1fr]">
        <aside class="sticky top-0 z-30 border-b border-white/10 bg-[#0c0c0d]/95 p-5 backdrop-blur-xl lg:h-screen lg:border-b-0 lg:border-r lg:p-6">
            <div class="flex items-center gap-3">
                <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-600 shadow-lg shadow-red-600/25">
                    <span class="text-lg font-black">YT</span>
                </div>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.28em] text-red-300">Admin Panel</p>
                    <h1 class="text-xl font-black">YouTube OS</h1>
                </div>
            </div>

            <nav class="mt-9 grid gap-2 text-sm font-semibold text-gray-300">
                <a class="flex items-center justify-between rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-white" href="{{ route('youtube.dashboard') }}">
                    <span>Dashboard</span>
                    <span class="h-2 w-2 rounded-full bg-red-400"></span>
                </a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white/5 hover:text-white" href="#connect">Connect Channel</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white/5 hover:text-white" href="#channels">Channels</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white/5 hover:text-white" href="#videos">Video Library</a>
                <a class="rounded-xl px-4 py-3 transition hover:bg-white/5 hover:text-white" href="#sync">Sync Logs</a>
            </nav>

            <div class="mt-8 rounded-xl border border-white/10 bg-white/[0.03] p-4">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500">API Status</p>
                <div class="mt-3 flex items-center gap-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-green-400 shadow-[0_0_18px_rgba(74,222,128,.7)]"></span>
                    <span class="text-sm font-semibold text-gray-200">Official Google APIs</span>
                </div>
                <p class="mt-2 text-xs leading-5 text-gray-500">OAuth tokens are encrypted. Sync jobs run through Laravel queues.</p>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-8">
                @csrf
                <button class="w-full rounded-xl border border-white/10 px-4 py-3 text-sm font-bold text-gray-300 transition hover:border-red-500/70 hover:bg-red-500/10 hover:text-white">Logout</button>
            </form>
        </aside>

        <main class="min-w-0 p-4 sm:p-6 xl:p-8">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm font-semibold text-green-100">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm font-semibold text-red-100">{{ $errors->first() }}</div>
            @endif

            <header class="overflow-hidden rounded-2xl border border-white/10 bg-[#111113]">
                <div class="grid gap-6 p-6 lg:grid-cols-[1fr_auto] lg:items-center xl:p-8">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="rounded-full border border-yellow-400/30 bg-yellow-400/10 px-3 py-1 text-xs font-black uppercase tracking-wider text-yellow-300">Production Ready</span>
                            <span class="rounded-full border border-white/10 bg-black/40 px-3 py-1 text-xs font-semibold text-gray-400">Data API v3 + Analytics API</span>
                        </div>
                        <h2 class="mt-5 max-w-4xl text-3xl font-black tracking-tight sm:text-5xl">YouTube Analytics & Metadata Control Center</h2>
                        <p class="mt-4 max-w-3xl text-sm leading-7 text-gray-400 sm:text-base">Manage connected YouTube accounts, sync channels and videos, inspect performance, and keep admin data organized from one focused dashboard.</p>
                    </div>
                    <a href="{{ route('youtube.oauth.redirect') }}" class="inline-flex h-12 items-center justify-center rounded-xl bg-red-600 px-5 text-sm font-black text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">Connect Google</a>
                </div>
                <div class="grid border-t border-white/10 bg-black/25 sm:grid-cols-3">
                    <div class="p-5">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Connected Accounts</p>
                        <p class="mt-1 text-2xl font-black">{{ $accounts->count() }}</p>
                    </div>
                    <div class="border-t border-white/10 p-5 sm:border-l sm:border-t-0">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Last Sync</p>
                        <p class="mt-1 text-2xl font-black">{{ optional($stats['channelsList']->max('last_synced_at'))->diffForHumans() ?? 'Never' }}</p>
                    </div>
                    <div class="border-t border-white/10 p-5 sm:border-l sm:border-t-0">
                        <p class="text-xs uppercase tracking-wider text-gray-500">Queue Mode</p>
                        <p class="mt-1 text-2xl font-black">{{ config('queue.default') }}</p>
                    </div>
                </div>
            </header>

            <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                @foreach([
                    ['label' => 'Channels', 'value' => $stats['channels'], 'tone' => 'text-red-300'],
                    ['label' => 'Videos', 'value' => $stats['videos'], 'tone' => 'text-blue-300'],
                    ['label' => 'Shorts', 'value' => $stats['shorts'], 'tone' => 'text-purple-300'],
                    ['label' => 'Views', 'value' => number_format($stats['views']), 'tone' => 'text-yellow-300'],
                    ['label' => 'Subscribers', 'value' => number_format($stats['subscribers']), 'tone' => 'text-green-300'],
                ] as $card)
                    <div class="group rounded-2xl border border-white/10 bg-[#111113] p-5 transition hover:-translate-y-0.5 hover:border-white/20">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-black uppercase tracking-wider text-gray-500">{{ $card['label'] }}</p>
                            <span class="h-2 w-2 rounded-full bg-current {{ $card['tone'] }}"></span>
                        </div>
                        <p class="mt-4 text-3xl font-black tracking-tight {{ $card['tone'] }}">{{ $card['value'] }}</p>
                        <p class="mt-2 text-xs text-gray-500">Stored in admin database</p>
                    </div>
                @endforeach
            </section>

            <section class="mt-6 grid gap-6 xl:grid-cols-[1.45fr_0.85fr]">
                <div class="rounded-2xl border border-white/10 bg-[#111113] p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xl font-black">Performance Trend</h3>
                            <p class="mt-1 text-sm text-gray-500">Recent uploaded videos by view count</p>
                        </div>
                        <div class="flex rounded-xl border border-white/10 bg-black/40 p-1 text-xs font-bold text-gray-400">
                            <span class="rounded-lg bg-white/10 px-3 py-2 text-white">Views</span>
                            <span class="px-3 py-2">Watch time</span>
                            <span class="px-3 py-2">Engagement</span>
                        </div>
                    </div>
                    <canvas id="viewsChart" class="mt-6 max-h-80"></canvas>
                </div>

                <div id="connect" class="rounded-2xl border border-white/10 bg-[#111113] p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-black">Connect Channel</h3>
                            <p class="mt-1 text-sm text-gray-500">Add channel by URL, handle, video, Short, or ID.</p>
                        </div>
                        <span class="rounded-full bg-red-500/10 px-3 py-1 text-xs font-bold text-red-300">OAuth</span>
                    </div>

                    <form method="POST" action="{{ route('youtube.channels.store') }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label class="text-xs font-black uppercase tracking-wider text-gray-500">Connected Account</label>
                            <select name="youtube_account_id" class="mt-2 w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm text-white outline-none transition focus:border-red-500" required>
                                <option value="">Select account</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->connected_email }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-black uppercase tracking-wider text-gray-500">Channel Input</label>
                            <input name="channel_input" class="mt-2 w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm outline-none transition placeholder:text-gray-600 focus:border-red-500" placeholder="@handle or YouTube URL" required>
                        </div>
                        <button class="w-full rounded-xl bg-yellow-400 px-5 py-3 text-sm font-black text-black transition hover:bg-yellow-300">Fetch & Queue Sync</button>
                    </form>

                    <div class="mt-6 space-y-3">
                        @forelse($accounts as $account)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-black/40 p-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-bold text-gray-200">{{ $account->connected_email }}</p>
                                    <p class="text-xs text-gray-500">{{ $account->revoked_at ? 'Revoked' : 'Active connection' }}</p>
                                </div>
                                <form method="POST" action="{{ route('youtube.accounts.revoke', $account) }}">
                                    @csrf
                                    <button class="rounded-lg border border-red-500/30 px-3 py-2 text-xs font-bold text-red-300 transition hover:bg-red-500/10">Revoke</button>
                                </form>
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-white/15 p-5 text-center text-sm text-gray-500">Connect Google before adding a channel.</div>
                        @endforelse
                    </div>
                </div>
            </section>

            <section id="channels" class="mt-6 rounded-2xl border border-white/10 bg-[#111113]">
                <div class="flex flex-col gap-4 border-b border-white/10 p-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h3 class="text-xl font-black">Channel Database</h3>
                        <p class="mt-1 text-sm text-gray-500">Synced channel records with indexed metadata.</p>
                    </div>
                    <input class="w-full rounded-xl border border-white/10 bg-black px-4 py-3 text-sm outline-none placeholder:text-gray-600 focus:border-red-500 md:max-w-xs" placeholder="Search channel">
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left text-sm">
                        <thead class="bg-black/30 text-xs uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-4">Channel</th>
                                <th class="px-4 py-4">Subscribers</th>
                                <th class="px-4 py-4">Views</th>
                                <th class="px-4 py-4">Videos</th>
                                <th class="px-4 py-4">Sync Status</th>
                                <th class="px-6 py-4 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @forelse($stats['channelsList'] as $channel)
                                <tr class="transition hover:bg-white/[0.03]">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $channel->profile_image_url ?: 'https://placehold.co/80x80/111111/ffffff?text=YT' }}" class="h-11 w-11 rounded-xl object-cover" alt="">
                                            <div class="min-w-0">
                                                <p class="truncate font-black">{{ $channel->title }}</p>
                                                <p class="truncate text-xs text-gray-500">{{ $channel->channel_id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-5 font-semibold">{{ number_format($channel->subscriber_count) }}</td>
                                    <td class="px-4 py-5 font-semibold">{{ number_format($channel->view_count) }}</td>
                                    <td class="px-4 py-5 font-semibold">{{ number_format($channel->video_count) }}</td>
                                    <td class="px-4 py-5">
                                        <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-bold text-green-300">{{ optional($channel->last_synced_at)->diffForHumans() ?? 'Never synced' }}</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <form method="POST" action="{{ route('youtube.channels.sync', $channel) }}">
                                            @csrf
                                            <button class="rounded-xl border border-red-500/40 px-4 py-2 text-xs font-black text-red-200 transition hover:bg-red-500/10">Sync Now</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-6 py-14 text-center text-gray-500">No channel records yet. Connect Google and fetch your first channel.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="videos" class="mt-6 grid gap-6 xl:grid-cols-[1fr_0.9fr]">
                <div class="rounded-2xl border border-white/10 bg-[#111113] p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-black">Top Performing Videos</h3>
                            <p class="mt-1 text-sm text-gray-500">Ranked by stored view count.</p>
                        </div>
                        <span class="rounded-full bg-white/5 px-3 py-1 text-xs font-bold text-gray-400">{{ $stats['topVideos']->count() }} rows</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse($stats['topVideos'] as $video)
                            <a href="{{ $video->video_url }}" target="_blank" class="group block rounded-xl border border-white/10 bg-black/35 p-4 transition hover:border-red-500/50 hover:bg-black/60">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="min-w-0">
                                        <p class="truncate font-black group-hover:text-red-100">{{ $video->title }}</p>
                                        <p class="mt-2 text-sm text-gray-500">{{ number_format($video->view_count) }} views · {{ $video->is_short ? 'Short' : 'Video' }}</p>
                                    </div>
                                    <span class="rounded-lg bg-white/5 px-2.5 py-1 text-xs font-bold text-gray-400">{{ number_format($video->like_count) }} likes</span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-xl border border-dashed border-white/15 p-8 text-center text-sm text-gray-500">Video data appears after the first sync completes.</div>
                        @endforelse
                    </div>
                </div>

                <div id="sync" class="rounded-2xl border border-white/10 bg-[#111113] p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-black">Sync Activity</h3>
                            <p class="mt-1 text-sm text-gray-500">Latest background job results.</p>
                        </div>
                        <span class="rounded-full bg-blue-500/10 px-3 py-1 text-xs font-bold text-blue-300">Queue</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        @forelse($syncLogs as $log)
                            <div class="rounded-xl border border-white/10 bg-black/35 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <p class="font-black">{{ ucfirst(str_replace('_', ' ', $log->type)) }}</p>
                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $log->status === 'success' ? 'bg-green-500/10 text-green-300' : 'bg-red-500/10 text-red-300' }}">{{ $log->status }}</span>
                                </div>
                                <p class="mt-2 text-sm text-gray-500">{{ $log->channel?->title ?? 'Unknown channel' }} · {{ $log->created_at->diffForHumans() }}</p>
                                @if($log->message)
                                    <p class="mt-2 rounded-lg bg-red-500/10 p-3 text-sm text-red-200">{{ $log->message }}</p>
                                @endif
                            </div>
                        @empty
                            <div class="rounded-xl border border-dashed border-white/15 p-8 text-center text-sm text-gray-500">Sync logs will appear after jobs run.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        const labels = @json($stats['recentVideos']->pluck('published_at')->map(fn($date) => optional($date)->format('M d'))->values());
        const values = @json($stats['recentVideos']->pluck('view_count')->values());
        const chartElement = document.getElementById('viewsChart');

        new Chart(chartElement, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['No data'],
                datasets: [{
                    label: 'Views',
                    data: values.length ? values : [0],
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,.14)',
                    pointBackgroundColor: '#facc15',
                    pointBorderWidth: 0,
                    tension: .35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,.05)' }, ticks: { color: '#8a8a8a' } },
                    y: { grid: { color: 'rgba(255,255,255,.05)' }, ticks: { color: '#8a8a8a' } }
                }
            }
        });
    </script>
</body>
</html>
