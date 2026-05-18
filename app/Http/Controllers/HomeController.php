<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index()
    {
        $slider = Slider::where('status', '0')->get();
        $artikels = Blog::latest()->limit(10)->get();
        $videos = Video::latest()->limit(3)->get();
        $photos = Photo::latest()->limit(4)->get();
        $sections = Page::all()->keyBy('slug');

        return view('welcome', compact(
            'slider',
            'artikels',
            'videos',
            'photos',
            'sections'
        ));
    }
}
