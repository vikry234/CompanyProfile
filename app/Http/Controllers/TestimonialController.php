<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(6);
        return view('admin.testimonial.index', compact('testimonials'));
    }


    public function create()
    {
        return view('admin.testimonial.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'pesan' => 'required',
            'avatar' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/testimonials'), $nama_file);
            $data['avatar'] = $nama_file;
        }

        Testimonial::create($data);

        return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $testimonials = Testimonial::findOrfail($id);
        return view('admin.testimonial.edit', compact('testimonials'));
    }

    public function update(Request $request, $id)
    {
        $testimonials = Testimonial::findOrfail($id);

        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'pesan' => 'required',
            'judul_singkat' => 'required',
            'avatar' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $testimonials->nama = $request->nama;
        $testimonials->jabatan = $request->jabatan;
        $testimonials->pesan = $request->pesan;
        $testimonials->judul_singkat = $request->judul_singkat;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/testimonials'), $nama_file);
            $testimonials->avatar = $nama_file;
        }

        $testimonials->save();

        return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $testimonials = Testimonial::findOrFail($id);
        $testimonials->delete();
        return redirect()->route('testimonials.index')->with('success', 'Testimoni berhasil dihapus!');
    }
}
