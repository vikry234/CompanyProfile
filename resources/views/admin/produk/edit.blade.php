@extends('layouts.admin')

@section('page-title', 'Edit Produk')

@section('content')<!-- Ganti semua kode Grid Anda dengan form edit yang benar -->
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-[2.5rem] shadow-xl">
        <h2 class="text-2xl font-bold mb-6">Edit Produk: {{ $produk->nama_produk }}</h2>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" enctype="multipart/form-data">
            @csrf
            <!-- Gambar Preview -->
            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-700 mb-2">Gambar Produk</label>
                <div class="relative w-48 aspect-[3/4] overflow-hidden rounded-2xl mb-4">
                    <img src="{{ asset('uploads/produk/' . $produk->gambar) }}" class="w-full h-full object-cover">
                </div>
                <input type="file" name="gambar" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100" />
            </div>

            <!-- Input Nama -->
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4f46e5] outline-none">
            </div>

            <!-- Input Harga -->
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700">Harga</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-[#4f46e5] outline-none">
            </div>

            <button type="submit" class="w-full py-4 bg-[#4f46e5] text-white font-bold rounded-2xl shadow-lg hover:bg-[#3f37c9] transition-all">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection