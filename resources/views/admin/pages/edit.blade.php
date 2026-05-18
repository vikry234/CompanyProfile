@extends('layouts.admin')

@section('page-title', 'Edit Halaman: ' . $page->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ route('admin.pages.index') }}">Pages</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Edit Editor</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Edit Halaman</h1>
            <p class="text-slate-500 mt-2 font-medium">Lakukan perubahan pada konten halaman dengan mudah.</p>
        </div>
        <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Kembali
        </a>
    </div>

    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8 md:p-10">
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Judul Halaman</label>
                            <input type="text" name="title" value="{{ old('title', $page->title) }}"
                                class="w-full px-6 py-5 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-xl font-black text-slate-800 placeholder:text-slate-300 outline-none"
                                placeholder="Masukkan Judul Halaman..." required>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Isi Konten</label>
                            <div class="rounded-2xl overflow-hidden border-2 border-slate-100">
                                <textarea name="content" id="summernote" required>{{ old('content', $page->content) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Gambar Unggulan</label>
                    <div class="relative group">
                        <div id="preview-container" class="relative overflow-hidden rounded-[2rem] aspect-square bg-slate-50 border-4 {{ $page->image ? 'border-solid border-indigo-500' : 'border-dashed border-slate-200' }} flex flex-col items-center justify-center transition-all group-hover:border-indigo-400">

                            @if($page->image)
                            <img id="image-preview" src="{{ asset('storage/' . $page->image) }}" alt="Preview" class="w-full h-full object-cover">
                            <div id="placeholder-ui" class="hidden text-center p-4">
                                <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Ganti Gambar</p>
                            </div>
                            @else
                            <img id="image-preview" src="#" alt="Preview" class="hidden w-full h-full object-cover">
                            <div id="placeholder-ui" class="text-center p-4">
                                <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Pilih Gambar</p>
                            </div>
                            @endif
                        </div>
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(this)">
                    </div>
                    <p class="text-center text-[10px] text-slate-400 mt-4 font-medium italic">*Klik gambar untuk mengganti</p>
                </div>

                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 p-8 space-y-6">
                    <label class="block text-xs font-black text-indigo-600 uppercase tracking-widest text-center border-b border-indigo-50 pb-4">Aksi Tambahan (Button)</label>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Teks Tombol</label>
                        <input type="text" name="button_text" value="{{ old('button_text', $page->button_text) }}"
                            class="w-full px-5 py-3 bg-slate-50 border-2 border-transparent rounded-xl focus:bg-white focus:border-indigo-500 transition-all text-sm font-bold outline-none"
                            placeholder="Contoh: Selengkapnya">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Link Tombol</label>
                        <input type="text" name="button_link" value="{{ old('button_link', $page->button_link) }}"
                            class="w-full px-5 py-3 bg-slate-50 border-2 border-transparent rounded-xl focus:bg-white focus:border-indigo-500 transition-all text-sm font-bold outline-none"
                            placeholder="/visi-misi">
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-amber-500 text-white text-sm font-black rounded-[2rem] hover:bg-amber-600 hover:shadow-xl hover:shadow-amber-100 transition-all uppercase tracking-[0.2em] flex items-center justify-center group">
                    <span>Perbarui Halaman</span>
                    <i class="fas fa-sync-alt ml-3 group-hover:rotate-180 transition-transform duration-500"></i>
                </button>
            </div>

        </div>
    </form>
</div>

<style>
    .note-editor.note-frame {
        border: none !important;
        font-family: inherit;
    }

    .note-toolbar {
        background-color: #f8fafc !important;
        border-bottom: 2px solid #f1f5f9 !important;
        padding: 10px 20px !important;
    }

    .note-btn {
        background: white !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: none !important;
        border-radius: 8px !important;
    }
</style>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 450,
            placeholder: 'Edit konten halaman di sini...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onInit: function() {
                    $('.note-editable').css('padding', '30px');
                    $('.note-editable').css('font-size', '16px');
                }
            }
        });
    });

    function previewImage(input) {
        const file = input.files[0];
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('placeholder-ui');
        const container = document.getElementById('preview-container');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                container.classList.remove('border-dashed');
                container.classList.add('border-solid', 'border-indigo-500');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush