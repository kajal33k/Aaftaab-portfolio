<?php

namespace App\Http\Controllers;

use App\Models\FeaturedVideo;
use App\Models\HomePageLink;
use App\Models\HomePageSetting;
use App\Models\ShortClip;
use App\Models\Song;
use App\Models\Testimonial;

class HomeController extends Controller
{
    // public function index()
    // {
    //     $homepage = HomePageSetting::first();
    //     $featuredVideos = FeaturedVideo::all();
    //     $shorts = ShortClip::all();
    //     $songs = Song::all();
    //     $testimonials = Testimonial::all();
    //     $listenLinks = HomePageLink::where('type', 'listen')->get();
    //     $followLinks = HomePageLink::where('type', 'follow')->get();

    //     return view('home', compact(
    //         'homepage',
    //         'featuredVideos',
    //         'shorts',
    //         'songs',
    //         'testimonials',
    //         'listenLinks',
    //         'followLinks'
    //     ));
    // }

    public function index(){
        return view('frontend.index');
    }

    public function about(){
        return view('frontend.about');
    }
    
    public function contact(){
        return view('frontend.contact');
    }
}
