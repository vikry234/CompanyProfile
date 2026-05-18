@extends('layouts.layouts')

@section('title', 'Detail ' . $item->nama_produk)

@section('content')
<section class="py-32 bg-[#fcfcfc] min-h-screen">

    <div class="container mx-auto px-4 max-w-7xl">

        <!-- BAGIAN DETAIL UTAMA -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start mb-24">

            <div class="relative">
                <div class="overflow-hidden rounded-[2.5rem] bg-white ring-1 ring-slate-100">
                    <a href="{{ asset('uploads/produk/' . $item->gambar) }}" data-fancybox="product-main">
                        <img src="{{ asset('uploads/produk/' . $item->gambar) }}"
                            class="w-full aspect-[4/5] object-cover hover:scale-105 transition-transform duration-700"
                            alt="{{ $item->nama_produk }}">
                    </a>
                </div>
            </div>

            <div class="flex flex-col py-4">
                <nav class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.3em] text-[#4f46e5] mb-8">
                    <span>{{ $item->kategori }}</span>
                    <span class="w-12 h-[1px] bg-[#4f46e5]"></span>
                    <span class="text-slate-400">Detail Katalog</span>
                </nav>

                <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-6 leading-[1.1]">
                    {{ $item->nama_produk }}
                </h1>

                <div class="flex items-center gap-6 mb-10">
                    <span class="text-3xl font-black text-slate-900">
                        Rp{{ number_format($item->harga) }}
                    </span>
                    <!-- <div class="px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-100">
                        Ready Stock
                    </div> -->
                </div>

                <div class="prose prose-slate max-w-none mb-12">
                    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Deskripsi Produk</h3>
                    <p class="text-slate-600 text-lg leading-relaxed italic">
                        "{{ $item->deskripsi ?? 'Kualitas terbaik yang dirancang khusus untuk memenuhi kebutuhan profesional Anda dengan standar durabilitas tinggi.' }}"
                    </p>
                </div>

                <div class="flex flex-wrap gap-4 pt-6 border-t border-slate-100">
                    <a href="https://wa.me/628123456789?text=Halo, saya ingin bertanya tentang produk: {{ $item->nama_produk }}"
                        target="_blank"
                        class="flex-1 text-center px-6 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-[#4f46e5] hover:text-white transition-all duration-300 group flex items-center justify-center gap-3 group">
                        <i class="fab fa-whatsapp text-xl"></i>
                        Konsultasi via WhatsApp
                        <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                    </a>
                    <a href="{{ route('produk.all') }}" class="px-6 py-3 bg-white text-slate-900 border border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition-all">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-slate-100 mb-20">

        <!-- BAGIAN PRODUK LAINNYA -->
        <div class="rekomendasi">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-2xl font-black text-slate-900 flex items-center gap-4">
                    <span class="w-2 h-8 bg-[#4f46e5] rounded-full"></span>
                    Produk Lainnya
                </h2>
                <a href="{{ route('produk.all') }}" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-[#4f46e5] hover:text-white transition-all duration-300 group">
                    Lihat Semua
                    <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>

                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($produks as $produk_lain)
                <div class="group relative bg-white rounded-[2rem] p-4 border border-slate-50 transition-all duration-500">
                    <div class="overflow-hidden rounded-[1.5rem] aspect-square mb-6">
                        <img src="{{ asset('uploads/produk/' . $produk_lain->gambar) }}"
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                            alt="{{ $produk_lain->nama_produk }}">
                    </div>
                    <div class="px-2">
                        <h3 class="font-bold text-slate-800 mb-2 truncate">{{ $produk_lain->nama_produk }}</h3>
                        <p class="text-[#4f46e5] font-black mb-4">Rp{{ number_format($produk_lain->harga) }}</p>
                        <a href="{{ route('produk.detail', $produk_lain->slug) }}" class="block w-full py-3 bg-slate-50 text-slate-500 rounded-xl text-center text-xs font-bold hover:bg-[#4f46e5] hover:text-white transition-all">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 italic">Tidak ada produk rekomendasi.</p>
                @endforelse
            </div>
        </div>

    </div>
</section>
@endsection