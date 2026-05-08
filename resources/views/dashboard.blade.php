<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard | RAVI AAFTAAB</title>
        <script src="https://cdn.tailwindcss.com"></script>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                html{font-family:system-ui, sans-serif;background:#0a0a0a;color:#fff}
                body{margin:0}
                *,*:before,*:after{box-sizing:border-box}
                a{text-decoration:none;color:inherit}
                .admin-gradient{background:linear-gradient(135deg,#1a0a0a 0%,#2d0a0a 50%,#1a0a0a 100%)}
                .red-accent{color:#ff3333}
                .yellow-accent{color:#ffc107}
                .shadow-red{box-shadow:0 0 20px rgba(255, 51, 51, 0.2)}
            </style>
        @endif
    </head>
    <body class="bg-black">
        <div class="min-h-screen">
            <header class="admin-gradient border-b-4 border-red-600 py-8">
                <div class="max-w-7xl mx-auto px-5 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-12 h-12 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-2xl font-black text-yellow-400">⚡</span>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-widest text-yellow-400 font-bold">Admin Panel</p>
                                <h1 class="text-4xl font-black text-white">Dashboard</h1>
                            </div>
                        </div>
                        <p class="text-sm text-gray-300 ml-15">Manage all your content • Real-time Updates</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('frontend.index') }}" class="rounded-lg bg-gradient-to-r from-yellow-400 to-yellow-500 px-6 py-3 text-sm font-bold text-black transition hover:shadow-lg shadow-yellow-500/50">View Live Site</a>
                        <button class="rounded-lg border-2 border-red-600 text-red-400 px-6 py-3 text-sm font-bold transition hover:bg-red-600/10">Logout</button>
                    </div>
                </div>
            </header>

            <main class="max-w-7xl mx-auto px-5 py-12">
                @if(session('success'))
                    <div class="mb-8 rounded-lg border-l-4 border-green-500 bg-green-500/10 p-5 text-green-100 backdrop-blur-sm">
                        <p class="font-bold">✓ Success</p>
                        {{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-8 rounded-lg border-l-4 border-red-500 bg-red-500/10 p-5 text-red-100">
                        <p class="font-bold">✗ Errors</p>
                        <ul class="mt-2 text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('dashboard.update') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <!-- Hero Section -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-xl">🎬</span>
                            </div>
                            <h2 class="text-2xl font-black text-yellow-400">Hero Section</h2>
                        </div>
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Hero Name</label>
                                <input type="text" name="hero_name" value="{{ old('hero_name', $homepage->hero_name ?? 'RAVI') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white font-semibold focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Highlight Text</label>
                                <input type="text" name="hero_highlight" value="{{ old('hero_highlight', $homepage->hero_highlight ?? 'AAFTAAB') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white font-semibold focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Tagline</label>
                                <input type="text" name="hero_tagline" value="{{ old('hero_tagline', $homepage->hero_tagline ?? 'Original Hindi Songs, Ghazals, Rap & Emotional Music') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition lg:col-span-2" />
                            </div>
                            <div class="space-y-3 lg:col-span-2">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Description</label>
                                <textarea name="hero_description" rows="3" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition">{{ old('hero_description', $homepage->hero_description ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="mt-8 grid gap-4 lg:grid-cols-3">
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Subscribers</label>
                                <input type="text" name="subscribers" value="{{ old('subscribers', $homepage->subscribers ?? '2.4M') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white text-center font-bold text-lg focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Total Views</label>
                                <input type="text" name="total_views" value="{{ old('total_views', $homepage->total_views ?? '128M') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white text-center font-bold text-lg focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Total Songs</label>
                                <input type="text" name="total_songs" value="{{ old('total_songs', $homepage->total_songs ?? '42') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white text-center font-bold text-lg focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                        </div>

                        <div class="mt-8 grid gap-4 lg:grid-cols-2">
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">YouTube URL</label>
                                <input type="url" name="youtube_url" value="{{ old('youtube_url', $homepage->youtube_url ?? '#') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Spotify URL</label>
                                <input type="url" name="spotify_url" value="{{ old('spotify_url', $homepage->spotify_url ?? '#') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Latest Release URL</label>
                                <input type="url" name="latest_release_url" value="{{ old('latest_release_url', $homepage->latest_release_url ?? '#') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Notify URL</label>
                                <input type="url" name="notify_url" value="{{ old('notify_url', $homepage->notify_url ?? '#') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                        </div>
                    </div>

                    <!-- Release & About Section -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-xl">📝</span>
                            </div>
                            <h2 class="text-2xl font-black text-yellow-400">Release & About</h2>
                        </div>
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Upcoming Title</label>
                                <input type="text" name="upcoming_title" value="{{ old('upcoming_title', $homepage->upcoming_title ?? 'DIL KE KARIB') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">Upcoming Subtitle</label>
                                <input type="text" name="upcoming_subtitle" value="{{ old('upcoming_subtitle', $homepage->upcoming_subtitle ?? 'A new emotional ghazal — releasing this Friday across all platforms.') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3 lg:col-span-2">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">About Title</label>
                                <input type="text" name="about_title" value="{{ old('about_title', $homepage->about_title ?? 'About the Artist') }}" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition" />
                            </div>
                            <div class="space-y-3 lg:col-span-2">
                                <label class="block text-sm font-bold text-yellow-400 uppercase tracking-wider">About Text</label>
                                <textarea name="about_text" rows="4" class="w-full rounded-lg border-2 border-red-600/50 bg-black/80 px-4 py-3 text-white focus:border-yellow-400 focus:outline-none transition">{{ old('about_text', $homepage->about_text ?? 'Ravi Verma "Aftaab" is an independent Indian music artist and songwriter creating original Hindi songs, emotional ghazals, rap tracks, and lyrical music. Through poetry and melody, he tells stories of love, longing, and the everyday city soul.') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Videos Section -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-xl">🎥</span>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-black text-yellow-400">Featured Videos</h2>
                                <p class="text-xs text-gray-400 mt-1">Edit premium video cards shown on homepage</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            @foreach($featuredVideos as $index => $video)
                                <div class="rounded-lg border border-red-600/20 bg-black/40 p-5">
                                    <input type="hidden" name="featured_videos[{{ $index }}][id]" value="{{ $video->id }}" />
                                    <div class="grid gap-4 lg:grid-cols-5">
                                        <div class="lg:col-span-2">
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Title</label>
                                            <input type="text" name="featured_videos[{{ $index }}][title]" value="{{ old("featured_videos.$index.title", $video->title) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Subtitle</label>
                                            <input type="text" name="featured_videos[{{ $index }}][subtitle]" value="{{ old("featured_videos.$index.subtitle", $video->subtitle) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Views</label>
                                            <input type="text" name="featured_videos[{{ $index }}][views]" value="{{ old("featured_videos.$index.views", $video->views) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Duration</label>
                                            <input type="text" name="featured_videos[{{ $index }}][duration]" value="{{ old("featured_videos.$index.duration", $video->duration) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                    </div>
                                    <div class="grid gap-4 lg:grid-cols-5 mt-4">
                                        <div class="lg:col-span-2">
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Image URL</label>
                                            <input type="url" name="featured_videos[{{ $index }}][image_url]" value="{{ old("featured_videos.$index.image_url", $video->image_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div class="lg:col-span-3">
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Video URL</label>
                                            <input type="url" name="featured_videos[{{ $index }}][video_url]" value="{{ old("featured_videos.$index.video_url", $video->video_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Shorts Section -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-xl">⚡</span>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-black text-yellow-400">Shorts</h2>
                                <p class="text-xs text-gray-400 mt-1">Manage quick-hit video clips</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            @foreach($shorts as $index => $short)
                                <div class="rounded-lg border border-red-600/20 bg-black/40 p-5">
                                    <input type="hidden" name="shorts[{{ $index }}][id]" value="{{ $short->id }}" />
                                    <div class="grid gap-4 lg:grid-cols-4">
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Title</label>
                                            <input type="text" name="shorts[{{ $index }}][title]" value="{{ old("shorts.$index.title", $short->title) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Category</label>
                                            <input type="text" name="shorts[{{ $index }}][category]" value="{{ old("shorts.$index.category", $short->category) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Views</label>
                                            <input type="text" name="shorts[{{ $index }}][views]" value="{{ old("shorts.$index.views", $short->views) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Image URL</label>
                                            <input type="url" name="shorts[{{ $index }}][image_url]" value="{{ old("shorts.$index.image_url", $short->image_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="text-xs font-bold text-yellow-400 uppercase">Video URL</label>
                                        <input type="url" name="shorts[{{ $index }}][video_url]" value="{{ old("shorts.$index.video_url", $short->video_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Latest Songs Section with YouTube Integration -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                    <span class="text-xl">🎵</span>
                                </div>
                                <div>
                                    <h2 class="text-2xl font-black text-yellow-400">Latest Songs</h2>
                                    <p class="text-xs text-gray-400 mt-1">Manage songs with YouTube integration</p>
                                </div>
                            </div>
                            <button type="button" onclick="openYouTubeModal()" class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-700">
                                <span class="text-base leading-none">+</span>
                                Fetch from YouTube
                            </button>
                        </div>
                        <div class="space-y-4">
                            @foreach($songs as $index => $song)
                                <div class="rounded-lg border border-red-600/20 bg-black/40 p-5">
                                    <input type="hidden" name="songs[{{ $index }}][id]" value="{{ $song->id }}" />
                                    <div class="grid gap-4 lg:grid-cols-4">
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Title</label>
                                            <input type="text" name="songs[{{ $index }}][title]" value="{{ old("songs.$index.title", $song->title) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Category</label>
                                            <input type="text" name="songs[{{ $index }}][category]" value="{{ old("songs.$index.category", $song->category) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div class="lg:col-span-2">
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Image URL</label>
                                            <input type="url" name="songs[{{ $index }}][image_url]" value="{{ old("songs.$index.image_url", $song->image_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="text-xs font-bold text-yellow-400 uppercase">Song URL</label>
                                        <input type="url" name="songs[{{ $index }}][song_url]" value="{{ old("songs.$index.song_url", $song->song_url) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Testimonials Section -->
                    <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                                <span class="text-xl">💬</span>
                            </div>
                            <div class="flex-1">
                                <h2 class="text-2xl font-black text-yellow-400">Testimonials</h2>
                                <p class="text-xs text-gray-400 mt-1">Fan reviews and quotes</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            @foreach($testimonials as $index => $testimonial)
                                <div class="rounded-lg border border-red-600/20 bg-black/40 p-5">
                                    <input type="hidden" name="testimonials[{{ $index }}][id]" value="{{ $testimonial->id }}" />
                                    <div class="grid gap-4 lg:grid-cols-3">
                                        <div>
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Name</label>
                                            <input type="text" name="testimonials[{{ $index }}][name]" value="{{ old("testimonials.$index.name", $testimonial->name) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                        <div class="lg:col-span-2">
                                            <label class="text-xs font-bold text-yellow-400 uppercase">Detail</label>
                                            <input type="text" name="testimonials[{{ $index }}][detail]" value="{{ old("testimonials.$index.detail", $testimonial->detail) }}" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" />
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <label class="text-xs font-bold text-yellow-400 uppercase">Quote</label>
                                        <textarea name="testimonials[{{ $index }}][quote]" rows="2" class="mt-1 w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none">{{ old("testimonials.$index.quote", $testimonial->quote) }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Links Section -->
                    <div class="grid gap-8 lg:grid-cols-2">
                        <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
                                    <span class="text-xl">🎧</span>
                                </div>
                                <h2 class="text-2xl font-black text-yellow-400">Listen Links</h2>
                            </div>
                            <div class="space-y-4">
                                @foreach($listenLinks as $index => $link)
                                    <div class="rounded-lg border border-red-600/20 bg-black/40 p-4">
                                        <input type="hidden" name="listen_links[{{ $index }}][id]" value="{{ $link->id }}" />
                                        <input type="hidden" name="listen_links[{{ $index }}][type]" value="listen" />
                                        <input type="text" name="listen_links[{{ $index }}][label]" value="{{ old("listen_links.$index.label", $link->label) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none mb-2" placeholder="Label" />
                                        <input type="url" name="listen_links[{{ $index }}][url]" value="{{ old("listen_links.$index.url", $link->url) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none mb-2" placeholder="URL" />
                                        <input type="text" name="listen_links[{{ $index }}][icon]" value="{{ old("listen_links.$index.icon", $link->icon) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" placeholder="Icon name" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="rounded-xl border border-red-600/30 bg-gradient-to-br from-black via-red-950/20 to-black p-8 shadow-red">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-yellow-500 flex items-center justify-center">
                                    <span class="text-xl">👥</span>
                                </div>
                                <h2 class="text-2xl font-black text-yellow-400">Follow Links</h2>
                            </div>
                            <div class="space-y-4">
                                @foreach($followLinks as $index => $link)
                                    <div class="rounded-lg border border-red-600/20 bg-black/40 p-4">
                                        <input type="hidden" name="follow_links[{{ $index }}][id]" value="{{ $link->id }}" />
                                        <input type="hidden" name="follow_links[{{ $index }}][type]" value="follow" />
                                        <input type="text" name="follow_links[{{ $index }}][label]" value="{{ old("follow_links.$index.label", $link->label) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none mb-2" placeholder="Label" />
                                        <input type="url" name="follow_links[{{ $index }}][url]" value="{{ old("follow_links.$index.url", $link->url) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none mb-2" placeholder="URL" />
                                        <input type="text" name="follow_links[{{ $index }}][icon]" value="{{ old("follow_links.$index.icon", $link->icon) }}" class="w-full rounded border border-red-600/30 bg-black px-3 py-2 text-white text-sm focus:border-yellow-400 focus:outline-none" placeholder="Icon name" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-4 sticky bottom-0">
                        <button type="button" onclick="history.back()" class="rounded-lg border-2 border-red-600 text-red-400 px-8 py-3 font-bold transition hover:bg-red-600/10">Cancel</button>
                        <button type="submit" class="rounded-lg bg-gradient-to-r from-yellow-400 via-yellow-500 to-yellow-400 px-8 py-3 font-black text-black transition hover:shadow-lg shadow-yellow-500/50">💾 Save All Changes</button>
                    </div>
                </form>
            </main>

            <!-- YouTube Fetch Modal -->
            <div id="youtube-modal" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/85 p-4 backdrop-blur-sm">
                <div class="w-full max-w-2xl overflow-hidden rounded-xl border border-red-600/40 bg-[#070707] shadow-2xl shadow-red-600/20">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-lg bg-red-600 flex items-center justify-center">
                            <span class="text-xl">📺</span>
                        </div>
                        <h3 class="text-2xl font-black text-yellow-400">Fetch from YouTube</h3>
                    </div>
                    <form onsubmit="fetchYouTubeSong(event)" class="space-y-5 p-6">
                        <div>
                            <label class="block text-sm font-bold text-yellow-400 uppercase mb-2">YouTube URL or Video ID</label>
                            <input type="text" id="youtube-url" placeholder="https://youtu.be/dQw4w9WgXcQ" class="w-full rounded-lg border border-red-600/50 bg-black px-4 py-3 text-white outline-none transition placeholder:text-gray-600 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/10" required />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-yellow-400 uppercase mb-2">Song Title (Optional)</label>
                            <input type="text" id="song-title" placeholder="Optional. Leave empty to use YouTube title." class="w-full rounded-lg border border-red-600/50 bg-black px-4 py-3 text-white outline-none transition placeholder:text-gray-600 focus:border-yellow-400 focus:ring-4 focus:ring-yellow-400/10" />
                        </div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-4">
                                <p class="text-xs uppercase tracking-wider text-gray-500">Metadata</p>
                                <p class="mt-1 text-sm font-semibold text-white">Title, channel, stats</p>
                            </div>
                            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-4">
                                <p class="text-xs uppercase tracking-wider text-gray-500">Fallback</p>
                                <p class="mt-1 text-sm font-semibold text-white">oEmbed + thumbnail</p>
                            </div>
                            <div class="rounded-lg border border-white/10 bg-white/[0.03] p-4">
                                <p class="text-xs uppercase tracking-wider text-gray-500">Quota</p>
                                <p class="mt-1 text-sm font-semibold text-white">10,000 units/day</p>
                            </div>
                        </div>
                        <div id="youtube-preview" class="hidden overflow-hidden rounded-lg border border-white/10 bg-black/60">
                            <div class="grid gap-0 sm:grid-cols-[180px_1fr]">
                                <img id="youtube-preview-image" src="" alt="YouTube thumbnail preview" class="h-full min-h-32 w-full object-cover">
                                <div class="p-4">
                                    <p id="youtube-preview-title" class="text-base font-bold text-white"></p>
                                    <p id="youtube-preview-channel" class="mt-2 text-sm text-gray-400"></p>
                                    <p id="youtube-preview-meta" class="mt-3 text-xs uppercase tracking-wider text-yellow-400"></p>
                                </div>
                            </div>
                        </div>
                        <div id="youtube-status" class="hidden rounded-lg border border-yellow-500/40 bg-yellow-500/10 p-4 text-sm text-yellow-100"></div>
                        <div class="flex gap-3">
                            <button type="button" onclick="closeYouTubeModal()" class="flex-1 rounded-lg border border-red-600/70 px-4 py-3 font-bold text-red-300 transition hover:bg-red-600/10">Close</button>
                            <button id="youtube-submit" type="submit" class="flex-1 rounded-lg bg-red-600 px-4 py-3 font-bold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60">Fetch Metadata</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            function openYouTubeModal() {
                document.getElementById('youtube-modal').classList.remove('hidden');
                document.getElementById('youtube-modal').classList.add('flex');
            }

            function closeYouTubeModal() {
                document.getElementById('youtube-modal').classList.add('hidden');
                document.getElementById('youtube-modal').classList.remove('flex');
            }

            function fetchYouTubeSong(e) {
                e.preventDefault();
                const url = document.getElementById('youtube-url').value;
                const statusDiv = document.getElementById('youtube-status');
                statusDiv.classList.remove('hidden');
                statusDiv.innerHTML = '⏳ Fetching song data...';

                fetch('{{ route("dashboard.fetch-youtube") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ youtube_url: url })
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        statusDiv.innerHTML = '✓ Song fetched! Refresh to see it added.';
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        statusDiv.innerHTML = '✗ ' + (data.message || 'Failed to fetch');
                    }
                })
                .catch(err => {
                    statusDiv.innerHTML = '✗ Error: ' + err.message;
                });
            }

            function fetchYouTubeSong(e) {
                e.preventDefault();

                const url = document.getElementById('youtube-url').value;
                const title = document.getElementById('song-title').value;
                const statusDiv = document.getElementById('youtube-status');
                const preview = document.getElementById('youtube-preview');
                const submitButton = document.getElementById('youtube-submit');

                statusDiv.classList.remove('hidden');
                statusDiv.className = 'rounded-lg border border-yellow-500/40 bg-yellow-500/10 p-4 text-sm text-yellow-100';
                statusDiv.innerHTML = 'Fetching YouTube metadata...';
                preview.classList.add('hidden');
                submitButton.disabled = true;
                submitButton.innerHTML = 'Fetching...';

                fetch('{{ route("dashboard.fetch-youtube") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                    },
                    body: JSON.stringify({ youtube_url: url, song_title: title })
                })
                .then(async response => {
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Failed to fetch metadata');
                    }

                    return data;
                })
                .then(data => {
                    if (!data.success) {
                        throw new Error(data.message || 'Failed to fetch metadata');
                    }

                    const metadata = data.metadata || {};
                    document.getElementById('youtube-preview-image').src = metadata.thumbnail_url || '';
                    document.getElementById('youtube-preview-title').innerHTML = data.song.title || metadata.title || 'YouTube Video';
                    document.getElementById('youtube-preview-channel').innerHTML = metadata.channel || 'Channel metadata unavailable';
                    document.getElementById('youtube-preview-meta').innerHTML = metadata.view_count ? `${Number(metadata.view_count).toLocaleString()} views` : (data.api_key_configured ? 'API metadata saved' : 'Fallback metadata saved');
                    preview.classList.remove('hidden');
                    statusDiv.className = 'rounded-lg border border-green-500/40 bg-green-500/10 p-4 text-sm text-green-100';
                    statusDiv.innerHTML = 'Song saved. Refreshing the dashboard...';
                    setTimeout(() => location.reload(), 1400);
                })
                .catch(err => {
                    statusDiv.className = 'rounded-lg border border-red-500/40 bg-red-500/10 p-4 text-sm text-red-100';
                    statusDiv.innerHTML = err.message;
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = 'Fetch Metadata';
                });
            }
        </script>
    </body>
</html>
                        <h2 class="text-xl font-semibold mb-6">Hero section</h2>
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Hero name</label>
                                <input type="text" name="hero_name" value="{{ old('hero_name', $homepage->hero_name ?? 'RAVI') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Highlight</label>
                                <input type="text" name="hero_highlight" value="{{ old('hero_highlight', $homepage->hero_highlight ?? 'AAFTAAB') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Tagline</label>
                                <input type="text" name="hero_tagline" value="{{ old('hero_tagline', $homepage->hero_tagline ?? 'Original Hindi Songs, Ghazals, Rap & Emotional Music') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Description</label>
                                <textarea name="hero_description" rows="3" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none">{{ old('hero_description', $homepage->hero_description ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="grid gap-6 lg:grid-cols-3 mt-8">
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Subscribers</label>
                                <input type="text" name="subscribers" value="{{ old('subscribers', $homepage->subscribers ?? '2.4M') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Total views</label>
                                <input type="text" name="total_views" value="{{ old('total_views', $homepage->total_views ?? '128M') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Songs</label>
                                <input type="text" name="total_songs" value="{{ old('total_songs', $homepage->total_songs ?? '42') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                        </div>

                        <div class="grid gap-6 mt-8 lg:grid-cols-2">
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">YouTube URL</label>
                                <input type="url" name="youtube_url" value="{{ old('youtube_url', $homepage->youtube_url ?? '#') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Spotify URL</label>
                                <input type="url" name="spotify_url" value="{{ old('spotify_url', $homepage->spotify_url ?? '#') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Latest release URL</label>
                                <input type="url" name="latest_release_url" value="{{ old('latest_release_url', $homepage->latest_release_url ?? '#') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Notify URL</label>
                                <input type="url" name="notify_url" value="{{ old('notify_url', $homepage->notify_url ?? '#') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                        </div>
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <h2 class="text-xl font-semibold mb-6">Release & about</h2>
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Upcoming title</label>
                                <input type="text" name="upcoming_title" value="{{ old('upcoming_title', $homepage->upcoming_title ?? 'DIL KE KARIB') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4">
                                <label class="block text-sm text-[#d8d2cc]">Upcoming subtitle</label>
                                <input type="text" name="upcoming_subtitle" value="{{ old('upcoming_subtitle', $homepage->upcoming_subtitle ?? 'A new emotional ghazal — releasing this Friday across all platforms.') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4 lg:col-span-2">
                                <label class="block text-sm text-[#d8d2cc]">About title</label>
                                <input type="text" name="about_title" value="{{ old('about_title', $homepage->about_title ?? 'About the Artist') }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none" />
                            </div>
                            <div class="space-y-4 lg:col-span-2">
                                <label class="block text-sm text-[#d8d2cc]">About text</label>
                                <textarea name="about_text" rows="4" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white outline-none">{{ old('about_text', $homepage->about_text ?? 'Ravi Verma “Aftaab” is an independent Indian music artist and songwriter creating original Hindi songs, emotional ghazals, rap tracks, and lyrical music. Through poetry and melody, he tells stories of love, longing, and the everyday city soul.') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Featured videos</h2>
                                <p class="text-sm text-[#9e948f]">Edit cards shown on the homepage.</p>
                            </div>
                        </div>
                        @foreach($featuredVideos as $index => $video)
                            <div class="grid gap-4 mb-6 lg:grid-cols-5">
                                <input type="hidden" name="featured_videos[{{ $index }}][id]" value="{{ $video->id }}" />
                                <div class="lg:col-span-2">
                                    <label class="block text-sm text-[#d8d2cc]">Title</label>
                                    <input type="text" name="featured_videos[{{ $index }}][title]" value="{{ old("featured_videos.$index.title", $video->title) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Subtitle</label>
                                    <input type="text" name="featured_videos[{{ $index }}][subtitle]" value="{{ old("featured_videos.$index.subtitle", $video->subtitle) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Views</label>
                                    <input type="text" name="featured_videos[{{ $index }}][views]" value="{{ old("featured_videos.$index.views", $video->views) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Duration</label>
                                    <input type="text" name="featured_videos[{{ $index }}][duration]" value="{{ old("featured_videos.$index.duration", $video->duration) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="block text-sm text-[#d8d2cc]">Image URL</label>
                                    <input type="url" name="featured_videos[{{ $index }}][image_url]" value="{{ old("featured_videos.$index.image_url", $video->image_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-3">
                                    <label class="block text-sm text-[#d8d2cc]">Video URL</label>
                                    <input type="url" name="featured_videos[{{ $index }}][video_url]" value="{{ old("featured_videos.$index.video_url", $video->video_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Shorts</h2>
                                <p class="text-sm text-[#9e948f]">Manage the quick hit cards.</p>
                            </div>
                        </div>
                        @foreach($shorts as $index => $short)
                            <div class="grid gap-4 mb-6 lg:grid-cols-4">
                                <input type="hidden" name="shorts[{{ $index }}][id]" value="{{ $short->id }}" />
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Title</label>
                                    <input type="text" name="shorts[{{ $index }}][title]" value="{{ old("shorts.$index.title", $short->title) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Category</label>
                                    <input type="text" name="shorts[{{ $index }}][category]" value="{{ old("shorts.$index.category", $short->category) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Views</label>
                                    <input type="text" name="shorts[{{ $index }}][views]" value="{{ old("shorts.$index.views", $short->views) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Image URL</label>
                                    <input type="url" name="shorts[{{ $index }}][image_url]" value="{{ old("shorts.$index.image_url", $short->image_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-4">
                                    <label class="block text-sm text-[#d8d2cc]">Video URL</label>
                                    <input type="url" name="shorts[{{ $index }}][video_url]" value="{{ old("shorts.$index.video_url", $short->video_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Latest songs</h2>
                                <p class="text-sm text-[#9e948f]">Manage the song cards shown on homepage.</p>
                            </div>
                        </div>
                        @foreach($songs as $index => $song)
                            <div class="grid gap-4 mb-6 lg:grid-cols-4">
                                <input type="hidden" name="songs[{{ $index }}][id]" value="{{ $song->id }}" />
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Title</label>
                                    <input type="text" name="songs[{{ $index }}][title]" value="{{ old("songs.$index.title", $song->title) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Category</label>
                                    <input type="text" name="songs[{{ $index }}][category]" value="{{ old("songs.$index.category", $song->category) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-2">
                                    <label class="block text-sm text-[#d8d2cc]">Image URL</label>
                                    <input type="url" name="songs[{{ $index }}][image_url]" value="{{ old("songs.$index.image_url", $song->image_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-4">
                                    <label class="block text-sm text-[#d8d2cc]">Song URL</label>
                                    <input type="url" name="songs[{{ $index }}][song_url]" value="{{ old("songs.$index.song_url", $song->song_url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <div class="flex items-center justify-between gap-3 mb-6">
                            <div>
                                <h2 class="text-xl font-semibold">Testimonials</h2>
                                <p class="text-sm text-[#9e948f]">Update fan review cards.</p>
                            </div>
                        </div>
                        @foreach($testimonials as $index => $testimonial)
                            <div class="grid gap-4 mb-6 lg:grid-cols-3">
                                <input type="hidden" name="testimonials[{{ $index }}][id]" value="{{ $testimonial->id }}" />
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Name</label>
                                    <input type="text" name="testimonials[{{ $index }}][name]" value="{{ old("testimonials.$index.name", $testimonial->name) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div>
                                    <label class="block text-sm text-[#d8d2cc]">Detail</label>
                                    <input type="text" name="testimonials[{{ $index }}][detail]" value="{{ old("testimonials.$index.detail", $testimonial->detail) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" />
                                </div>
                                <div class="lg:col-span-3">
                                    <label class="block text-sm text-[#d8d2cc]">Quote</label>
                                    <textarea name="testimonials[{{ $index }}][quote]" rows="3" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white">{{ old("testimonials.$index.quote", $testimonial->quote) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </section>

                    <section class="rounded-4xl border border-white/10 bg-[#111010] p-8 shadow-[0_25px_80px_rgba(0,0,0,0.3)]">
                        <div class="grid gap-6 lg:grid-cols-2">
                            <div>
                                <h2 class="text-xl font-semibold mb-4">Listen links</h2>
                                @foreach($listenLinks as $index => $link)
                                    <div class="grid gap-4 mb-4">
                                        <input type="hidden" name="listen_links[{{ $index }}][id]" value="{{ $link->id }}" />
                                        <input type="hidden" name="listen_links[{{ $index }}][type]" value="listen" />
                                        <input type="text" name="listen_links[{{ $index }}][label]" value="{{ old("listen_links.$index.label", $link->label) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="Label" />
                                        <input type="url" name="listen_links[{{ $index }}][url]" value="{{ old("listen_links.$index.url", $link->url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="URL" />
                                        <input type="text" name="listen_links[{{ $index }}][icon]" value="{{ old("listen_links.$index.icon", $link->icon) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="Icon name" />
                                    </div>
                                @endforeach
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold mb-4">Follow links</h2>
                                @foreach($followLinks as $index => $link)
                                    <div class="grid gap-4 mb-4">
                                        <input type="hidden" name="follow_links[{{ $index }}][id]" value="{{ $link->id }}" />
                                        <input type="hidden" name="follow_links[{{ $index }}][type]" value="follow" />
                                        <input type="text" name="follow_links[{{ $index }}][label]" value="{{ old("follow_links.$index.label", $link->label) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="Label" />
                                        <input type="url" name="follow_links[{{ $index }}][url]" value="{{ old("follow_links.$index.url", $link->url) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="URL" />
                                        <input type="text" name="follow_links[{{ $index }}][icon]" value="{{ old("follow_links.$index.icon", $link->icon) }}" class="w-full rounded-2xl border border-white/10 bg-[#090606] px-4 py-3 text-white" placeholder="Icon name" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <div class="flex justify-end">
                        <button type="submit" class="rounded-full bg-[#f8b803] px-8 py-3 font-semibold text-[#090606] transition hover:bg-[#ffd55a]">Save all changes</button>
                    </div>
                </form>
            </main>
        </div>
    </body>
</html>
