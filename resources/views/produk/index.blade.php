@extends('layouts.layouts')

@section('title', 'Semua Produk')

@section('content')
<section class="py-32 bg-[#f8fafc] min-h-screen">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- HEADER DENGAN AKSEN DEKORATIF -->
        <div class="relative text-center mb-20">
            <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black uppercase tracking-[0.3em] text-[#4f46e5] bg-indigo-50 rounded-full">
                Katalog Resmi
            </span>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-6 tracking-tight">
                Semua <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Produk</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">
                Eksplorasi koleksi instrumen dan perangkat berkualitas tinggi yang dirancang untuk mendukung performa profesional Anda.
            </p>
            <!-- Dekorasi Blur Background -->
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-64 h-64 bg-indigo-200/30 blur-[100px] -z-10 rounded-full"></div>
        </div>

        <!-- GRID PRODUK -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

            @forelse($produks as $produk)
            <div class="group relative bg-white rounded-[2.5rem] p-5 border border-slate-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(79,70,229,0.15)] hover:-translate-y-2 transition-all duration-500 overflow-hidden">

                <!-- Badge Kategori (Opsional) -->
                <div class="absolute top-8 left-8 z-10">
                    <span class="px-3 py-1 bg-white/90 backdrop-blur-md shadow-sm rounded-lg text-[9px] font-bold uppercase tracking-wider text-slate-800">
                        {{ $produk->kategori ?? 'New Arrival' }}
                    </span>
                </div>

                <!-- Gambar dengan Overlay Hover -->
                <div class="relative overflow-hidden rounded-[2rem] aspect-[4/5] mb-6 shadow-inner bg-slate-50">
                    <img src="{{ asset('uploads/produk/' . $produk->gambar) }}"
                        class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                        alt="{{ $produk->nama_produk }}">

                    <!-- Hover Overlay Button -->
                    <div class="absolute inset-0 bg-indigo-900/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#4f46e5] shadow-xl scale-50 group-hover:scale-100 transition-transform duration-500">
                            <i class="fas fa-eye"></i>
                        </div>
                    </div>
                </div>

                <!-- Info Produk -->
                <div class="px-2 pb-2 text-center">
                    <h3 class="font-bold text-slate-900 text-xl mb-2 group-hover:text-[#4f46e5] transition-colors line-clamp-1">
                        {{ $produk->nama_produk }}
                    </h3>

                    <div class="flex items-center justify-center gap-2 mb-6">
                        <span class="text-indigo-600 font-black text-lg">
                            Rp{{ number_format($produk->harga) }}
                        </span>
                    </div>

                    <a href="{{ route('produk.detail', $produk->slug) }}"
                        class="relative flex items-center justify-center w-full py-4 bg-slate-900 text-white rounded-2xl text-sm font-bold overflow-hidden group/btn">
                        <span class="relative z-10 flex items-center gap-2 transition-transform duration-300 group-hover/btn:scale-105">
                            Lihat Detail
                            <i class="fas fa-arrow-right text-[10px] opacity-50 group-hover/btn:translate-x-1 transition-transform"></i>
                        </span>
                        <!-- Efek kilau saat hover -->
                        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 to-violet-600 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-500"></div>
                    </a>
                </div>

            </div>

            @empty
            <div class="col-span-full py-20 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-box-open text-slate-300 text-3xl"></i>
                </div>
                <p class="text-slate-400 font-medium italic">Ups! Katalog kami sedang dalam pembaruan.</p>
            </div>
            @endforelse

        </div>
        <div class="mt-16 flex justify-center [&>nav]:inline-flex">
            {{ $produks->onEachSide(1)->links('pagination::simple-tailwind') }}
        </div>
    </div>
</section>
@endsection