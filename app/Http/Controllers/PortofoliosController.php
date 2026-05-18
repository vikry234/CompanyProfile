<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;

class PortofoliosController extends Controller
{
    public function index()
    {
        $total_photo = Photo::count();
        return view('admin.portofolios.index', [
            'photos' => Photo::Latest()->paginate(6),
            'total_photo' => $total_photo
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:1000', // Mengubah maksimum menjadi 1000 KB
        ]);

        $fileName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/photo'), $fileName); // Menyimpan gambar ke folder yang sesuai

        Photo::create([
            'judul' => $request->judul,
            'image' => $fileName,
        ]);

        return redirect()->route('portofolios')->with('success', 'Foto berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $photo = Photo::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1000', // Mengubah maksimum menjadi 1000 KB
        ]);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/photo'), $fileName); // Menyimpan gambar ke folder yang sesuai
        } else {
            $fileName = $photo->image; // Jika tidak ada file yang diunggah, gunakan nama file yang sudah ada
        }

        // Hapus file lama jika ada perubahan gambar
        if ($request->hasFile('image') && \File::exists(public_path('uploads/photo/' . $photo->image))) {
            \File::delete(public_path('uploads/photo/' . $photo->image));
        }

        $photo->update([
            'judul' => $request->judul,
            'image' => $fileName,
        ]);

        return redirect()->route('portofolios')->with('success', 'Foto berhasil diperbarui');
    }

    public function destroy($id)
    {
        $photo = Photo::findOrFail($id);

        // Hapus file gambar terkait
        if (\File::exists(public_path('uploads/photo/' . $photo->image))) {
            \File::delete(public_path('uploads/photo/' . $photo->image));
        }

        $photo->delete();

        return redirect()->route('portofolios')->with('success', 'Foto berhasil dihapus');
    }
}
