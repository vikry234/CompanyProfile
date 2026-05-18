<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\JadwalKegiatan;
use App\Models\PelajaranAgama;
use App\Models\pelajaranUmum;
use App\Models\Photo;
use App\Models\Sarana;
use App\Models\Slider;
use App\Models\Page;
use App\Models\Produk;
use App\Models\Testimonial;
use App\Models\TextLink;
use App\Models\Video;
use Illuminate\Http\Request;

class AppController extends Controller
{
    public function index()
    {
        $slider = Slider::where('status', '0')->get();
        $artikels = Blog::latest()->limit(10)->get();
        $photos = Photo::latest()->limit(4)->get();
        $sections = Page::all()->keyBy('slug');
        $produks = Produk::latest()->take(3)->get();
        $testimonials = Testimonial::latest()->limit(6)->get();
        $list_produk = Produk::orderBy('nama_produk', 'asc')->get();

        return view('welcome', compact(
            'slider',
            'artikels',
            'photos',
            'sections',
            'produks',
            'testimonials',
            'list_produk'
        ));
    }

    public function berita()
    {
        $artikels = Blog::orderBy('id', 'desc')->paginate(6); // Ubah 5 menjadi jumlah artikel per halaman yang diinginkan
        return view('berita.berita', [
            'artikels' => $artikels
        ]);
    }

    public function brosur()
    {
        $textLinks = TextLink::all();
        return view('brosur.brosur', compact('textLinks'));
    }

    public function kurikulum()
    {
        $pelajaranUmum = pelajaranUmum::all();
        $pelajaranAgama = PelajaranAgama::all();
        $jadwalKegiatan = JadwalKegiatan::all();

        return view('kurikulum.kurikulum', compact('pelajaranUmum', 'pelajaranAgama', 'jadwalKegiatan'));
    }


    public function youtube()
    {
        $videos = Video::latest('id')->paginate(6); // Mengambil foto terbaru dan membaginya menjadi halaman dengan 8 foto per halaman
        return view('youtube.youtube', ['videos' => $videos]);
    }

    public function portofolio()
    {
        $photos = Photo::latest()->paginate(8); // Mengambil foto terbaru dan membaginya menjadi halaman dengan 8 foto per halaman
        return view('portofolio.portofolio', ['photos' => $photos]);
    }

    public function testimonials()
    {
        $testimonials = Testimonial::latest()->get();
        return view('testimonials.testimonials', ['testimonials' => $testimonials]);
    }

    public function detail($slug)
    {
        // Ambil berita yang sedang dilihat
        $artikel = Blog::where('slug', $slug)->first();

        // Ambil berita lainnya, kecuali berita yang sedang dilihat
        $beritaLainnya = Blog::where('slug', '!=', $slug)->latest()->limit(6)->get();

        return view('berita.detail', [
            'artikel' => $artikel,
            'beritaLainnya' => $beritaLainnya
        ]);
    }
}
