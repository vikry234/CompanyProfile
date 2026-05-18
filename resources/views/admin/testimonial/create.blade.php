@extends('layouts.admin')

@section('page-title', 'Tambah Testimonial')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ route('testimonials.index') }}">Testimonial</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Buat Baru</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Tambah Testimonial</h1>
            <p class="text-slate-500 mt-2 font-medium">Masukkan ulasan positif dari klien untuk meningkatkan kepercayaan pengunjung.</p>
        </div>
        <a href="{{ route('testimonials.index') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
            <i class="fas fa-times mr-2 text-xs"></i> Batalkan
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <form action="{{ route('testimonials.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-14">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

                <div class="lg:col-span-4 space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Avatar Klien</label>
                        <div class="relative group mx-auto lg:mx-0 w-48 h-48 md:w-64 md:h-64">
                            <div id="image-preview-container" class="relative overflow-hidden rounded-full aspect-square bg-slate-50 border-4 border-dashed border-slate-200 flex flex-col items-center justify-center transition-all group-hover:border-indigo-400 group-hover:bg-indigo-50/30 shadow-inner">
                                <img id="image-preview" src="#" alt="Preview" class="hidden w-full h-full object-cover">
                                <div id="placeholder-content" class="text-center p-6">
                                    <div class="w-12 h-12 bg-white shadow-md rounded-2xl flex items-center justify-center text-indigo-500 mx-auto mb-4">
                                        <i class="fas fa-camera text-xl"></i>
                                    </div>
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">Pilih Foto</p>
                                </div>
                            </div>
                            <input type="file" name="avatar" id="avatar" class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(this)" required>

                            <div class="absolute inset-0 bg-indigo-600/10 rounded-full opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none flex items-center justify-center">
                                <span class="bg-white text-indigo-600 px-4 py-2 rounded-xl text-xs font-bold shadow-lg">Ganti Foto</span>
                            </div>
                        </div>
                        @error('avatar')
                        <p class="text-rose-500 text-[10px] font-bold mt-4 text-center lg:text-left uppercase tracking-wider"><i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                        @enderror
                        <p class="text-[10px] text-slate-400 mt-6 text-center lg:text-left leading-relaxed">Gunakan foto wajah klien yang jelas. Format persegi (1:1) sangat disarankan untuk hasil terbaik.</p>
                    </div>
                </div>

                <div class="lg:col-span-8 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="nama" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold placeholder:text-slate-300 outline-none"
                                placeholder="Contoh: Budi Santoso" required>
                            @error('nama') <p class="text-rose-500 text-[10px] font-bold ml-1 uppercase">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="jabatan" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Jabatan / Perusahaan</label>
                            <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan') }}"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold placeholder:text-slate-300 outline-none"
                                placeholder="Contoh: CEO di Tech Indonesia" required>
                            @error('jabatan') <p class="text-rose-500 text-[10px] font-bold ml-1 uppercase">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="judul_singkat" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Headline Ulasan</label>
                        <input type="text" name="judul_singkat" id="judul_singkat" value="{{ old('judul_singkat') }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold placeholder:text-slate-300 outline-none"
                            placeholder="Contoh: Pelayanan Sangat Cepat & Memuaskan!" required>
                        @error('judul_singkat') <p class="text-rose-500 text-[10px] font-bold ml-1 uppercase">{{ $message }}</p> @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="pesan" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Pesan Lengkap</label>
                        <textarea name="pesan" id="pesan" rows="5"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-medium placeholder:text-slate-300 outline-none leading-relaxed"
                            placeholder="Tuliskan detail pengalaman klien menggunakan layanan Anda..." required>{{ old('pesan') }}</textarea>
                        @error('pesan') <p class="text-rose-500 text-[10px] font-bold ml-1 uppercase">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full py-5 bg-indigo-600 text-white text-sm font-black rounded-2xl hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 transition-all uppercase tracking-[0.2em] flex items-center justify-center group">
                            <span>Simpan Testimonial</span>
                            <i class="fas fa-arrow-right ml-3 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
    function previewImage(input) {
        const file = input.files[0];
        const preview = document.getElementById('image-preview');
        const placeholder = document.getElementById('placeholder-content');
        const container = document.getElementById('image-preview-container');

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