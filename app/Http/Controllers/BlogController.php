<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Intervention\Image\ImageManagerStatic as Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Ambil keyword search
        $search = $request->search;

        // Query artikel
        $query = Blog::query();

        // Filter pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'LIKE', "%{$search}%")
                    ->orWhere('desc', 'LIKE', "%{$search}%");
            });
        }

        // Ambil data + pagination
        $artikels = $query
            ->latest()
            ->paginate(5)
            ->withQueryString();

        // Total artikel
        $total_artikel = Blog::count();

        return view('admin.blog.index', compact(
            'artikels',
            'total_artikel'
        ));
    }

    #Halaman Create
    public function create()
    {
        return view('admin.blog.create');
    }

    #Fungsi Store
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:1000',
            'desc' => 'required|string|max:50000',
        ]);

        $fileName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/artikel'), $fileName);

        // Proses pengolahan konten artikel
        // ...

        Blog::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'image' => $fileName,
            'desc' => $request->desc,
        ]);

        return redirect()->route('blog')->with('success', 'Artikel berhasil disimpan');
    }

    #Fungsi edit
    public function edit($id)
    {
        $artikel = Blog::find($id);
        return view('admin.blog.edit', [
            'artikel' => $artikel
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1000',
            'desc' => 'required|string|max:50000',
        ]);

        $artikel = Blog::findOrFail($id);

        // Jika ada file gambar baru diunggah
        if ($request->hasFile('image')) {
            // Hapus file gambar lama jika ada
            if (\File::exists(public_path('uploads/artikel/' . $artikel->image))) {
                \File::delete(public_path('uploads/artikel/' . $artikel->image));
            }

            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/artikel'), $fileName);
        } else {
            $fileName = $artikel->image; // Jika tidak ada file gambar baru, gunakan nama file yang sudah ada
        }

        // Proses pengolahan konten artikel
        // ...

        $artikel->update([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'image' => $fileName,
            'desc' => $request->desc,
        ]);

        return redirect()->route('blog')->with('success', 'Artikel berhasil diperbarui');
    }


    #Fungsi delete
    public function destroy($id)
    {
        $artikel = Blog::find($id);
        if (\File::exists('uploads/artikel/' . $artikel->image)) {
            \File::delete('uploads/artikel/' . $artikel->image);
        }

        $artikel->delete();

        return redirect(route('blog'))->with('success', 'data berhasil di hapus');
    }
}
