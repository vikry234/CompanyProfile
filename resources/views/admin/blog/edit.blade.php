@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 font-weight-bold text-slate-800 mb-1">Edit Artikel</h1>
            <p class="text-muted small mb-0">Perbarui informasi atau konten artikel yang sudah diterbitkan.</p>
        </div>
        <a href="{{ route('blog') }}" class="btn btn-white shadow-sm rounded-xl px-3 text-slate-600 font-weight-bold">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <form action="{{ route('blog.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-2xl p-4 mb-4">
                    <div class="form-group mb-4">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-2 d-block">Judul Kegiatan</label>
                        <input type="text" name="judul"
                            class="form-control form-control-lg border-0 bg-slate-50 rounded-xl px-4 py-3 text-slate-700 font-weight-bold @error('judul') is-invalid @enderror"
                            value="{{ old('judul', $artikel->judul) }}">
                        @error('judul')
                        <div class="invalid-feedback ml-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-2 d-block">Isi Artikel</label>
                        <div class="rounded-xl overflow-hidden border-slate-200">
                            <textarea name="desc" id="summernote">{!! old('desc', $artikel->desc) !!}</textarea>
                        </div>
                        @error('desc')
                        <div class="text-danger small mt-2 ml-2 font-weight-bold">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-2xl p-4 mb-4">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-3 d-block">Thumbnail Saat Ini</label>

                    <div class="mb-4 text-center p-2 bg-slate-50 rounded-2xl border border-slate-100">
                        <img src="{{ asset('uploads/artikel/' . $artikel->image) }}"
                            id="currentImage"
                            class="img-fluid rounded-xl shadow-sm w-100"
                            style="max-height: 180px; object-fit: cover;"
                            alt="current-image">
                        <p class="text-[10px] text-slate-400 mt-2 mb-0 italic">Gambar yang sedang digunakan</p>
                    </div>

                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-2 d-block text-indigo-600">Ganti Foto Baru</label>
                    <div class="image-upload-wrapper bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 p-3 text-center position-relative transition-all">
                        <input type="file" name="image" id="imageInput" class="position-absolute w-100 h-100 opacity-0 cursor-pointer" style="top:0; left:0; z-index:10;">
                        <div id="imagePreview" class="d-none">
                            <img src="" class="img-fluid rounded-xl shadow-sm mb-2" style="max-height: 150px; width: 100%; object-fit: cover;">
                            <p class="text-[10px] text-indigo-600 font-weight-bold">Foto baru terpilih!</p>
                        </div>
                        <div id="uploadPlaceholder">
                            <i class="fas fa-camera text-slate-300 mb-2"></i>
                            <p class="text-[10px] text-slate-500 mb-0 font-weight-bold">Pilih file untuk mengganti</p>
                        </div>
                    </div>
                    @error('image')
                    <div class="text-danger small mt-2 text-center font-weight-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card border-0 shadow-sm rounded-2xl p-4">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-3 d-block">Log Aktivitas</label>

                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="far fa-clock text-slate-400 mr-2 text-xs"></i>
                            <span class="text-xxs text-slate-400 font-weight-bold uppercase">DIBUAT PADA</span>
                        </div>
                        <div class="text-xs font-weight-bold text-slate-700 ml-4">
                            {{ $artikel->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <button type="submit" class="btn btn-indigo btn-block py-3 rounded-xl font-weight-bold shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">
                        <i class="fas fa-sync-alt mr-2"></i> Perbarui Artikel
                    </button>

                    <p class="text-[10px] text-center text-slate-400 mt-3 mb-0">Perubahan akan langsung terlihat di website utama.</p>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    :root {
        --indigo: #6366f1;
        --slate-800: #1e293b;
        --slate-50: #f8fafc;
        --slate-200: #e2e8f0;
    }

    /* Modern Styles */
    .bg-slate-50 {
        background-color: var(--slate-50);
    }

    .rounded-xl {
        border-radius: 1rem !important;
    }

    .rounded-2xl {
        border-radius: 1.5rem !important;
    }

    .text-xxs {
        font-size: 0.65rem;
    }

    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        border-color: var(--indigo);
    }

    /* Buttons */
    .btn-indigo {
        background-color: var(--indigo);
        color: white;
        border: none;
    }

    .btn-indigo:hover {
        background-color: #4f46e5;
        color: white;
        transform: translateY(-1px);
    }

    .btn-white {
        background: white;
        border: 1px solid var(--slate-200);
    }

    /* Image Upload UI */
    .image-upload-wrapper:hover {
        border-color: var(--indigo);
        background-color: #f1f5f9;
    }

    /* Summernote Customization */
    .note-editor.note-frame {
        border: 1px solid var(--slate-200) !important;
        border-radius: 1rem !important;
    }
</style>

<script>
    // Preview Image Logic
    document.getElementById('imageInput').onchange = evt => {
        const [file] = document.getElementById('imageInput').files
        if (file) {
            document.getElementById('imagePreview').classList.remove('d-none');
            document.getElementById('imagePreview').querySelector('img').src = URL.createObjectURL(file);
            document.getElementById('uploadPlaceholder').classList.add('d-none');
            // Beri efek blur pada gambar lama agar fokus ke yang baru
            document.getElementById('currentImage').style.opacity = "0.5";
            document.getElementById('currentImage').style.filter = "grayscale(100%)";
        }
    }
</script>
@endsection