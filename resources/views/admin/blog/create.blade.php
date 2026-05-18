@extends('layouts.admin')

@section('title', 'Buat Artikel Baru')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 font-weight-bold text-slate-800 mb-1">Tulis Artikel Baru</h1>
            <p class="text-muted small mb-0">Bagikan berita atau kegiatan terbaru perusahaan Anda.</p>
        </div>
        <a href="{{ route('blog') }}" class="btn btn-white shadow-sm rounded-xl px-3 text-slate-600 font-weight-bold">
            <i class="fas fa-times mr-1"></i> Batalkan
        </a>
    </div>

    <form action="{{ route('blog.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-2xl p-4 mb-4">
                    <div class="form-group mb-4">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-2 d-block">Judul Artikel</label>
                        <input type="text" name="judul"
                            class="form-control form-control-lg border-0 bg-slate-50 rounded-xl px-4 py-3 text-slate-700 font-weight-bold @error('judul') is-invalid @enderror"
                            placeholder="Masukkan judul yang menarik..."
                            value="{{ old('judul') }}">
                        @error('judul')
                        <div class="invalid-feedback ml-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-0">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-2 d-block">Isi Konten</label>
                        <div class="rounded-xl overflow-hidden border-slate-200">
                            <textarea name="desc" id="summernote">{{ old('desc') }}</textarea>
                        </div>
                        @error('desc')
                        <div class="text-danger small mt-2 ml-2 font-weight-bold">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-2xl p-4 mb-4">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-3 d-block">Thumbnail Artikel</label>

                    <div class="image-upload-wrapper bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 p-4 text-center position-relative transition-all">
                        <input type="file" name="image" id="imageInput" class="position-absolute w-100 h-100 opacity-0 cursor-pointer" style="top:0; left:0; z-index:10;">
                        <div id="imagePreview" class="d-none mb-3">
                            <img src="" class="img-fluid rounded-xl shadow-sm" style="max-height: 200px; width: 100%; object-fit: cover;">
                        </div>
                        <div id="uploadPlaceholder">
                            <i class="fas fa-cloud-upload-alt fa-3x text-slate-300 mb-3"></i>
                            <p class="text-xs text-slate-500 mb-0">Klik atau drag foto ke sini</p>
                            <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, WEBP (Maks. 2MB)</p>
                        </div>
                    </div>
                    @error('image')
                    <div class="text-danger small mt-2 text-center font-weight-bold">{{ $message }}</div>
                    @enderror
                </div>

                <div class="card border-0 shadow-sm rounded-2xl p-4">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1 mb-3 d-block">Pengaturan Publikasi</label>

                    <div class="d-flex align-items-center mb-3 p-3 bg-slate-50 rounded-xl">
                        <div class="icon-shape-sm bg-indigo-50 text-indigo-600 rounded-lg mr-3">
                            <i class="fas fa-eye text-xs"></i>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-400 font-weight-bold">VISIBILITAS</div>
                            <div class="text-sm font-weight-bold text-slate-700">Publik (Langsung)</div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-indigo btn-block py-3 rounded-xl font-weight-bold shadow-lg shadow-indigo-100 transition-all active:scale-[0.98]">
                        <i class="fas fa-paper-plane mr-2"></i> Terbitkan Artikel
                    </button>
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

    /* Input Styling */
    .form-control:focus {
        background-color: #fff !important;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        border-color: var(--indigo);
    }

    /* Sidebar Icons */
    .icon-shape-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-indigo-50 {
        background-color: #eef2ff;
    }

    .text-indigo-600 {
        color: var(--indigo);
    }

    /* Button Indigo */
    .btn-indigo {
        background-color: var(--indigo);
        color: white;
    }

    .btn-indigo:hover {
        background-color: #4f46e5;
        color: white;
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

    .note-toolbar {
        background: var(--slate-50) !important;
        border-bottom: 1px solid var(--slate-200) !important;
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
        }
    }
</script>
@endsection