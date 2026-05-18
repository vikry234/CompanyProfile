@extends('layouts.admin')

@section('page-title', 'Edit Slider Banner')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-6xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('home-slider') }}">Slider</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Perbarui Banner</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Edit Slider Banner</h1>
            <p class="text-slate-500 mt-2 font-medium">Sesuaikan visual, headline, dan tujuan link untuk promosi utama Anda.</p>
        </div>
        <a href="{{ url('home-slider') }}" class="inline-flex items-center px-6 py-3 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <form action="{{ url('update-slider/'. $slider->id) }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-14">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

                <div class="lg:col-span-12">
                    <label class="block text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Visual Banner Saat Ini (16:9)</label>
                    <div class="relative group">
                        <div id="image-preview-container" class="relative overflow-hidden rounded-[2rem] aspect-video bg-slate-50 border-4 border-solid border-indigo-500 flex flex-col items-center justify-center transition-all group-hover:border-indigo-400 shadow-inner">
                            <img id="image-preview" src="{{ asset('uploads/slider/'.$slider->image) }}" alt="Slider Banner" class="w-full h-full object-cover">

                            <div class="absolute inset-0 bg-indigo-900/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none">
                                <div class="bg-white/90 backdrop-blur px-6 py-3 rounded-2xl shadow-xl">
                                    <p class="text-indigo-600 font-bold text-sm"><i class="fas fa-camera mr-2"></i> Klik untuk Ganti Gambar</p>
                                </div>
                            </div>
                        </div>
                        <input type="file" name="image" id="image" class="absolute inset-0 opacity-0 cursor-pointer z-20" onchange="previewImage(this)">
                    </div>
                    <p class="text-[10px] text-slate-400 mt-4 italic text-center">Kosongkan jika tidak ingin mengubah gambar banner.</p>
                </div>

                <div class="lg:col-span-8 space-y-8">
                    <div class="space-y-2">
                        <label for="heading" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Judul Utama (Heading)</label>
                        <input type="text" name="heading" id="heading" value="{{ old('heading', $slider->heading) }}"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold placeholder:text-slate-300 outline-none"
                            placeholder="Masukkan headline menarik..." required>
                    </div>

                    <div class="space-y-2">
                        <label for="Description" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Deskripsi Singkat</label>
                        <textarea name="Description" id="Description" rows="3"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-medium placeholder:text-slate-300 outline-none leading-relaxed"
                            placeholder="Tuliskan sub-headline...">{{ old('Description', $slider->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label for="link" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">URL Tujuan (Link)</label>
                            <div class="relative">
                                <i class="fas fa-link absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 text-sm"></i>
                                <input type="text" name="link" id="link" value="{{ old('link', $slider->link) }}"
                                    class="w-full pl-12 pr-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold outline-none"
                                    placeholder="https://example.com/promo">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="link_name" class="block text-xs font-black text-slate-400 uppercase tracking-widest ml-1">Teks Tombol (Button Text)</label>
                            <input type="text" name="link_name" id="link_name" value="{{ old('link_name', $slider->link_name) }}"
                                class="w-full px-6 py-4 bg-slate-50 border-2 border-transparent rounded-2xl focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-slate-800 font-bold outline-none"
                                placeholder="Contoh: Daftar Sekarang">
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4 space-y-8">
                    <div class="bg-slate-50 rounded-3xl p-8 border border-slate-100">
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-6 text-center text-indigo-600">Pengaturan Status</label>

                        <div class="flex flex-col items-center gap-4">
                            <span class="text-xs font-bold text-slate-600">Sembunyikan Banner ini?</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="status" class="sr-only peer" value="1" {{ $slider->status == '1' ? 'checked' : '' }}>
                                <div class="w-14 h-7 bg-emerald-500 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-slate-300"></div>
                            </label>
                            <p class="text-[10px] text-slate-400 text-center font-medium uppercase tracking-tighter mt-2">
                                {{ $slider->status == '1' ? 'Saat ini: Tersembunyi' : 'Saat ini: Aktif' }}
                            </p>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full py-5 bg-indigo-600 text-white text-sm font-black rounded-2xl hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 transition-all uppercase tracking-[0.2em] flex items-center justify-center group shadow-lg shadow-indigo-100">
                            <span>Update Banner</span>
                            <i class="fas fa-sync-alt ml-3 group-hover:rotate-180 transition-transform duration-500"></i>
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<style>
    /* Custom utility untuk aspek rasio video (16:9) */
    .aspect-video {
        aspect-ratio: 16 / 9;
    }
</style>
@endsection

@push('js')
<script>
    // Fungsi untuk preview gambar yang dipilih
    function previewImage(input) {
        const file = input.files[0];
        const preview = document.getElementById('image-preview');
        const container = document.getElementById('image-preview-container');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                // Memberikan highlight border saat gambar baru dipilih
                container.classList.remove('border-indigo-500');
                container.classList.add('border-emerald-500');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush