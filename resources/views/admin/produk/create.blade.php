@extends('layouts.admin')

@section('page-title', 'Tambah Produk Baru')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tambah Produk</h1>
            <p class="text-slate-500 mt-1 font-medium">Lengkapi formulir di bawah untuk menambahkan produk baru ke katalog.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
            <i class="fas fa-arrow-left mr-2 text-xs"></i> Batal
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-12">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

                <!-- Left Side: Image Upload & Preview -->
                <div class="lg:col-span-5 space-y-6">
                    <label class="block text-sm font-bold text-slate-700 ml-1">Foto Produk</label>
                    <div class="relative group">
                        <div id="image-preview-container" class="relative overflow-hidden rounded-[3rem] aspect-[3/4] bg-slate-50 border-2 border-dashed border-slate-200 flex flex-col items-center justify-center transition-all group-hover:border-[#144171]/50">
                            <img id="image-preview" src="#" alt="Preview" class="hidden w-full h-full object-cover">
                            <div id="placeholder-content" class="text-center p-6">
                                <div class="w-16 h-16 bg-white shadow-sm rounded-2xl flex items-center justify-center text-slate-400 mx-auto mb-4">
                                    <i class="fas fa-cloud-upload-alt text-2xl"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-500">Klik atau Drag gambar ke sini</p>
                                <p class="text-xs text-slate-400 mt-1 uppercase tracking-tighter">Format: JPG, PNG, WEBP (Maks. 2MB)</p>
                            </div>
                        </div>
                        <input type="file" name="gambar" id="gambar" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewImage(this)" required>
                    </div>
                    @error('gambar')
                    <p class="text-rose-500 text-xs font-bold mt-2 ml-2 italic">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Right Side: Product Details -->
                <div class="lg:col-span-7 space-y-8">
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Nama Produk -->
                        <div class="space-y-2">
                            <label for="nama_produk" class="block text-sm font-bold text-slate-700 ml-1">Nama Produk</label>
                            <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}"
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#144171] transition-all text-slate-800 font-medium placeholder:text-slate-300"
                                placeholder="Masukkan nama produk..." required>
                            @error('nama_produk') <p class="text-rose-500 text-xs font-bold">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Harga -->
                            <div class="space-y-2">
                                <label for="harga" class="block text-sm font-bold text-slate-700 ml-1">Harga (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 font-bold">Rp</span>
                                    <input type="number" name="harga" id="harga" value="{{ old('harga') }}"
                                        class="w-full pl-14 pr-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#144171] transition-all text-slate-800 font-bold"
                                        placeholder="0" required>
                                </div>
                                @error('harga') <p class="text-rose-500 text-xs font-bold">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kategori -->
                            <div class="space-y-2">
                                <label for="kategori" class="block text-sm font-bold text-slate-700 ml-1">Kategori</label>
                                <select name="kategori" id="kategori"
                                    class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#144171] transition-all text-slate-800 font-medium appearance-none">
                                    <option value="" disabled selected>Pilih Kategori</option>
                                    <option value="Elektronik">Elektronik</option>
                                    <option value="Fashion">Fashion</option>
                                    <option value="Makanan">Makanan</option>
                                    <!-- Sesuaikan dengan kategori Anda -->
                                </select>
                                @error('kategori') <p class="text-rose-500 text-xs font-bold">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="space-y-2">
                            <label for="deskripsi" class="block text-sm font-bold text-slate-700 ml-1">Deskripsi Singkat</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4"
                                class="w-full px-6 py-4 bg-slate-50 border-none rounded-2xl focus:ring-2 focus:ring-[#144171] transition-all text-slate-800 font-medium placeholder:text-slate-300"
                                placeholder="Jelaskan keunggulan produk Anda...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full py-4 bg-[#144171] text-white text-base font-black rounded-2xl hover:bg-[#0d2d50] transition-all shadow-xl shadow-blue-900/20 uppercase tracking-widest">
                            Simpan Produk Ke Katalog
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
                container.classList.add('border-solid', 'border-[#144171]');
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush