<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use File;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $query = Produk::query();
        if ($search) {
            $query->where('nama_produk', 'LIKE', "%{$search}%")
                ->orWhere('deskripsi', 'LIKE', "%{$search}%");
        }
        $produks = $query->latest()->paginate(6)->withQueryString();
        $total_produk = Produk::count();
        return view('admin.produk.index', compact('produks', 'total_produk'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'kategori'    => 'required',
            'gambar'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        $data = $request->all();

        $slug = Str::slug($request->nama_produk);

        if (Produk::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }
        $data['slug'] = $slug;

        // Logika Upload Gambar
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_gambar = time() . '_' . $file->getClientOriginalName();
            $tujuan_upload = public_path('uploads/produk');

            if (!File::isDirectory($tujuan_upload)) {
                File::makeDirectory($tujuan_upload, 0777, true, true);
            }

            $file->move($tujuan_upload, $nama_gambar);
            $data['gambar'] = $nama_gambar;
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $produk->nama_produk = $request->nama_produk;
        $produk->harga = $request->harga;

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/produk'), $nama_file);
            $produk->gambar = $nama_file;
        }

        $produk->save();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    // DELETE: Menghapus produk
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        File::delete(public_path('uploads/produk/' . $produk->gambar));
        $produk->delete();

        return redirect()->back()->with('success', 'Produk telah dihapus.');
    }

    public function detail($slug)
    {
        $item = Produk::where('slug', $slug)->firstOrFail();

        $produks = Produk::where('slug', '!=', $slug)->limit(3)->get();

        return view('produk.detail', compact('item', 'produks'));
    }

    public function allProducts()
    {
        $produks = Produk::latest()->paginate(8); // ✅ pakai paginate
        return view('produk.index', compact('produks'));
    }
}
