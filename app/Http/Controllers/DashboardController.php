<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Photo;
use App\Models\Produk;
use App\Models\Sarana;
use App\Models\Slider;
use App\Models\Testimonial;
use App\Models\Video;
use App\Models\TextLink;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_artikel = Blog::count();
        $total_foto = Photo::count();
        $total_slider = Slider::count();
        $total_testimonials = Testimonial::count();
        $total_product = Produk::count();
        return view('admin.index', [
            'total_artikel' => $total_artikel,
            'total_foto' => $total_foto,
            'total_slider' => $total_slider,
            'total_testimonials' => $total_testimonials,
            'total_product' => $total_product
        ]);
    }
}
