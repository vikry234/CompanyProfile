<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->input('query');

        // Lakukan pencarian artikel berdasarkan judul atau konten
        $artikels = Blog::where('judul', 'like', "%$query%")
            ->orWhere('desc', 'like', "%$query%")
            ->paginate(6);
        return view('berita/berita', ['artikels' => $artikels]);
    }

    public function detail($slug)
    {
        $artikel = Blog::where('slug', $slug)->firstOrFail();

        // Ambil 1 berita lain
        $bacaJuga = Blog::where('id', '!=', $artikel->id)
            ->latest()
            ->first();

        if ($bacaJuga) {

            $bacaJugaHtml = '
<div class="baca-juga">
<strong>Baca juga:</strong><br>
<a href="' . url('/detail/' . $bacaJuga->slug) . '">
' . $bacaJuga->judul . '
</a>
</div>
';

            // =========================
            // SISIPKAN SETELAH PARAGRAF PERTAMA (ENTER)
            // =========================
            $paragraf = preg_split("/\n\s*\n/", $artikel->desc);

            if (count($paragraf) > 1) {
                $paragraf[0] .= "\n\n" . $bacaJugaHtml;
                $artikel->desc = implode("\n\n", $paragraf);
            } else {
                // fallback kalau cuma 1 paragraf
                $artikel->desc .= "\n\n" . $bacaJugaHtml;
            }
        }

        $beritaLainnya = Blog::latest()
            ->where('id', '!=', $artikel->id)
            ->take(5)
            ->get();

        return view('berita.detail', compact('artikel', 'beritaLainnya'));
    }
}
