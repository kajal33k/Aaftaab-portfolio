<?php

namespace Database\Seeders;

use App\Models\FeaturedVideo;
use App\Models\HomePageLink;
use App\Models\HomePageSetting;
use App\Models\ShortClip;
use App\Models\Song;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class HomepageSeeder extends Seeder
{
    public function run(): void
    {
        HomePageSetting::updateOrCreate(['id' => 1], [
            'hero_name' => 'RAVI',
            'hero_highlight' => 'AAFTAAB',
            'hero_tagline' => 'Original Hindi Songs, Ghazals, Rap & Emotional Music',
            'hero_description' => 'Ravi Verma “Aftaab” is an independent Indian music artist and songwriter creating original Hindi songs, emotional ghazals, rap tracks, and lyrical music.',
            'subscribers' => '2.4M',
            'total_views' => '128M',
            'total_songs' => '42',
            'youtube_url' => '#',
            'spotify_url' => '#',
            'latest_release_url' => '#',
            'notify_url' => '#',
            'upcoming_title' => 'DIL KE KARIB',
            'upcoming_subtitle' => 'A new emotional ghazal — releasing this Friday across all platforms.',
            'about_title' => 'About the Artist',
            'about_text' => 'Ravi Verma “Aftaab” is an independent Indian music artist and songwriter creating original Hindi songs, emotional ghazals, rap tracks, and lyrical music. Through poetry and melody, he tells stories of love, longing, and the everyday city soul.',
            'listen_title' => 'Listen Everywhere',
        ]);

        FeaturedVideo::truncate();
        FeaturedVideo::insert([
            [
                'title' => 'Tere Bina | Official Music Video',
                'subtitle' => '2.4M subscribers',
                'views' => '1.2M views · 2 weeks ago',
                'duration' => '4:12',
                'image_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80',
                'video_url' => '#',
            ],
            [
                'title' => 'Ghazal Sessions — Live in Studio',
                'subtitle' => 'Studio Session',
                'views' => '846K views · 1 month ago',
                'duration' => '4:12',
                'image_url' => 'https://images.unsplash.com/photo-1511376777868-611b54f68947?auto=format&fit=crop&w=900&q=80',
                'video_url' => '#',
            ],
            [
                'title' => 'Sheher Ki Raat | Lyrical Video',
                'subtitle' => 'Lyrical Video',
                'views' => '523K views · 6 months ago',
                'duration' => '4:12',
                'image_url' => 'https://images.unsplash.com/photo-1497032628192-86f99bcd76bc?auto=format&fit=crop&w=900&q=80',
                'video_url' => '#',
            ],
        ]);

        ShortClip::truncate();
        ShortClip::insert([
            [
                'title' => 'Ghazal Snippet',
                'category' => 'Ghazal',
                'views' => '2.1M views',
                'image_url' => 'https://images.unsplash.com/photo-1518552781829-4f9a9f10a7b1?auto=format&fit=crop&w=700&q=80',
                'video_url' => '#',
            ],
            [
                'title' => 'Rainy Vibes',
                'category' => 'Sad Song',
                'views' => '1.4M views',
                'image_url' => 'https://images.unsplash.com/photo-1512508497404-2d02914f2ee8?auto=format&fit=crop&w=700&q=80',
                'video_url' => '#',
            ],
            [
                'title' => 'Rap Freestyle',
                'category' => 'Rap',
                'views' => '987K views',
                'image_url' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=700&q=80',
                'video_url' => '#',
            ],
            [
                'title' => 'Studio Magic',
                'category' => 'Live',
                'views' => '612K views',
                'image_url' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=700&q=80',
                'video_url' => '#',
            ],
        ]);

        Song::truncate();
        Song::insert([
            [
                'title' => 'Tanhaai',
                'category' => 'Ghazal',
                'image_url' => 'https://images.unsplash.com/photo-1511376777868-611b54f68947?auto=format&fit=crop&w=700&q=80',
                'song_url' => '#',
            ],
            [
                'title' => 'Bheegi Yaadein',
                'category' => 'Sad Song',
                'image_url' => 'https://images.unsplash.com/photo-1497032628192-86f99bcd76bc?auto=format&fit=crop&w=700&q=80',
                'song_url' => '#',
            ],
            [
                'title' => 'Sheher Mera',
                'category' => 'Rap',
                'image_url' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=700&q=80',
                'song_url' => '#',
            ],
            [
                'title' => 'Tere Saath',
                'category' => 'Romantic',
                'image_url' => 'https://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=700&q=80',
                'song_url' => '#',
            ],
        ]);

        Testimonial::truncate();
        Testimonial::insert([
            [
                'name' => 'Aman K.',
                'quote' => 'Bahut zyada awesome music hai bhai. Ghazal sun ke aankh nam ho gayi.',
                'detail' => '2 days ago',
            ],
            [
                'name' => 'Priya S.',
                'quote' => 'Tanhaai is on repeat for a week now. Pure poetry.',
                'detail' => '5 days ago',
            ],
            [
                'name' => 'Rahul M.',
                'quote' => 'Rap aur ghazal dono mein master. Independent artists deserve more love!',
                'detail' => '1 week ago',
            ],
        ]);

        HomePageLink::where('type', 'listen')->delete();
        HomePageLink::insert([
            ['type' => 'listen', 'label' => 'YouTube', 'url' => '#', 'icon' => 'youtube'],
            ['type' => 'listen', 'label' => 'Spotify', 'url' => '#', 'icon' => 'spotify'],
            ['type' => 'listen', 'label' => 'Apple Music', 'url' => '#', 'icon' => 'apple-music'],
            ['type' => 'listen', 'label' => 'Instagram', 'url' => '#', 'icon' => 'instagram'],
        ]);

        HomePageLink::where('type', 'follow')->delete();
        HomePageLink::insert([
            ['type' => 'follow', 'label' => 'YouTube', 'url' => '#', 'icon' => 'youtube'],
            ['type' => 'follow', 'label' => 'Spotify', 'url' => '#', 'icon' => 'spotify'],
            ['type' => 'follow', 'label' => 'Apple Music', 'url' => '#', 'icon' => 'apple-music'],
            ['type' => 'follow', 'label' => 'Instagram', 'url' => '#', 'icon' => 'instagram'],
        ]);
    }
}
