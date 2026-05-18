@extends('layouts.layouts')
@section('title')

@endsection
@section('content')

@include('slider.slider')

<section id="join" class="py-16 md:py-24 overflow-hidden">
    <div class="container mx-auto px-4 md:px-6" data-aos="fade-up">
        <div class="row d-flex align-items-center g-5"> <!-- g-5 menambahkan gap yang pas antar kolom -->

            <!-- Kolom Gambar -->
            <div class="col-lg-6 mb-8 mb-lg-0">
                <div class="relative group">
                    <img src="{{ asset('assets/images/AboutUs.jpg') }}"
                        loading="lazy"
                        class="img-fluid rounded-2xl transition-transform duration-500 group-hover:scale-105"
                        alt="Tentang Kami"
                        data-aos="fade-up">
                    <!-- Dekorasi tambahan (opsional) -->
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-blue-600/10 rounded-full -z-10"></div>
                </div>
            </div>

            <!-- Kolom Teks -->
            <div class="col-lg-6 ps-lg-5">
                <div class="d-flex align-items-center mb-4">
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight" data-aos="fade-up">
                        Tentang Kami
                    </h2>
                </div>

                <p class="mb-8 text-base md:text-lg text-gray-600 leading-relaxed text-justify lg:text-left" data-aos="fade-up" data-aos-delay="100">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                </p>

                <div data-aos="fade-up" data-aos-delay="200">
                    <a href="/about" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition-all duration-300 group">
                        Selengkapnya
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- @foreach($sections as $index => $page)
@include('components.section', [
'page' => $page,
'reverse' => $loop->odd
])
@endforeach -->

<!-- Layanan Section -->
<section class="py-16 md:py-24 bg-white font-sans">
    <div class="max-w-6xl mx-auto px-6" x-data="{ tab: 'layanan' }" x-cloak data-aos="fade-up">

        <!-- SECTION HEADING -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-6 tracking-tight" data-aos="fade-up">
                Layanan dan produk ketenagakerjaan yang menyeluruh
            </h2>
            <p class="text-lg text-gray-500 max-w-3xl mx-auto leading-relaxed" data-aos="fade-up" data-aos-delay="100">
                Temukan jasa outsourcing dan manajemen tenaga kerja yang komprehensif melalui Staffinc dan tingkatkan produktivitas bisnis Anda.
            </p>
        </div>

        <!-- TAB NAVIGATOR (The Pills) -->
        <div class="flex justify-center mb-16">
            <div class="inline-flex items-center bg-gray-100 p-1.5 rounded-full border border-gray-200 shadow-inner" data-aos="fade-up" data-aos-delay="200">
                <!-- Tombol Labor Supply -->
                <button @click="tab = 'layanan'"
                    :class="tab === 'layanan' ? 'bg-white shadow-md text-gray-900' : 'text-gray-500 hover:text-gray-800'"
                    class="tab-transition flex items-center gap-2 px-8 py-3 rounded-full text-sm font-bold">
                    Layanan Las
                </button>

                <!-- Tombol Platform -->
                <button @click="tab = 'teknik'"
                    :class="tab === 'teknik' ? 'bg-white shadow-md text-gray-900' : 'text-gray-500 hover:text-gray-800'"
                    class="tab-transition px-8 py-3 rounded-full text-sm font-bold">
                    pesialisasi Teknik
                </button>

                <!-- Tombol BPO (Placeholder) -->
                <button @click="tab = 'keamanan'"
                    :class="tab === 'keamanan' ? 'bg-white shadow-md text-gray-900' : 'text-gray-500 hover:text-gray-800'"
                    class="tab-transition px-8 py-3 rounded-full text-sm font-bold">
                    Keamanan & Garansi
                </button>
            </div>
        </div>

        <!-- CONTENT GRID -->
        <div class="grid lg:grid-cols-2 gap-16 items-center" data-aos="fade-up" data-aos-delay="300">

            <!-- LEFT COLUMN: TEXT CONTENT -->
            <div class="order-2 lg:order-1">
                <!-- Content for Labor Supply -->
                <div x-show="tab === 'layanan'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 leading-snug">
                        Solusi Fabrikasi & Konstruksi
                    </h3>
                    <ul class="space-y-5 mb-10">
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Perbaikan struktur logam yang keropos atau patah untuk mengembalikan fungsinya.
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Pembuatan tangki, rak gudang berat, dan struktur baja untuk gudang atau pabrik.
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Layanan pengerjaan langsung di lokasi proyek untuk efisiensi waktu klien.
                        </li>
                    </ul>
                </div>

                <!-- Content for Platform -->
                <div x-show="tab === 'teknik'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 leading-snug">
                        Kualitas & Teknik </h3>
                    <ul class="space-y-5 mb-10">
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Penggunaan metode Las Argon (TIG) untuk hasil yang sangat rapi pada stainless steel atau Las MIG untuk kekuatan struktural baja.
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Jaminan penggunaan ketebalan besi sesuai spesifikasi yang dijanjikan (bukan besi banci).
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Tahap akhir berupa pengamplasan halus dan pengecatan anti-karat (epoxy) untuk daya tahan maksimal.
                        </li>
                    </ul>
                </div>

                <!-- Content for keamanan -->
                <div x-show="tab === 'keamanan'"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0">
                    <h3 class="text-3xl font-bold text-gray-900 mb-8 leading-snug">
                        Standar Kerja & Jaminan
                    </h3>
                    <ul class="space-y-5 mb-10">
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Semua pengerjaan ditangani oleh teknisi las berpengalaman yang memahami struktur keamanan.
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Pemberian garansi untuk setiap sambungan las jika terjadi kerusakan dalam jangka waktu tertentu setelah pengerjaan.
                        </li>
                        <li class="flex items-center gap-4 text-gray-600 font-medium">
                            <div class="flex-shrink-0 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-xs">✔</div>
                            Penggunaan peralatan pelindung diri lengkap untuk memastikan keamanan pengerjaan di lingkungan proyek klien.
                        </li>
                    </ul>
                </div>
            </div>


            <!-- RIGHT COLUMN: VISUAL/IMAGE -->
            <div class="order-1 rounded-3xl p-8 flex justify-center items-center">
                <!-- Image for Labor -->
                <img x-show=" tab === 'layanan'"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0" src="{{ asset('assets/images/Layanan.jpg') }}" width="400" height="300" alt="Labor Illustration" class="max-w-full" data-aos="fade-up" data-aos-delay="200">

                <!-- Image for Platform -->
                <img x-show=" tab === 'teknik'"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0" src="{{ asset('assets/images/Welding.png') }}" width="300" height="200" alt="Platform Dashboard" class="max-w-full" data-aos="fade-up" data-aos-delay="200">

                <!-- Image for  -->
                <img x-show=" tab === 'keamanan'"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-[-20px]"
                    x-transition:enter-end="opacity-100 translate-x-0" src="{{ asset('assets/images/Keamanan.jpg') }}" width="300" height="200" alt="Platform Dashboard" class="max-w-full" data-aos="fade-up" data-aos-delay="200">

            </div>

        </div>
    </div>
</section>

<!-- ======= Features Section ======= -->
<section id="features" class="py-16 md:py-24 bg-slate-50 font-sans overflow-hidden">
    <div class="container mx-auto px-6">

        <!-- HEADER SECTION -->
        <div class="text-center mb-16">
            <h2 class="text-indigo-600 font-bold text-sm uppercase tracking-[0.2em] mb-3" data-aos="fade-up">Core Values</h2>
            <p class="text-4xl font-extrabold text-slate-900 tracking-tight" data-aos="fade-up" data-aos-delay="100">Keunggulan Layanan Kami</p>
            <div class="w-20 h-1.5 bg-indigo-600 mx-auto mt-6 rounded-full" data-aos="fade-up" data-aos-delay="200"></div>
        </div>

        <!-- FEATURES GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:gap-x-12 gap-y-6">

            <!-- Feature Item 1 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="200">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-200 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Profesionalisme Tinggi</h3>
                </div>
            </div>

            <!-- Feature Item 2 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="300">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-500 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Komitmen pada Kedisiplinan</h3>
                </div>
            </div>

            <!-- Feature Item 3 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="400">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-500 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Inovasi Berkelanjutan</h3>
                </div>
            </div>

            <!-- Feature Item 4 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="500">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-500 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Pelayanan Pelanggan Terbaik</h3>
                </div>
            </div>

            <!-- Feature Item 5 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="600">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-500 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Kualitas dan Ketepatan</h3>
                </div>
            </div>

            <!-- Feature Item 6 -->
            <div class="group p-1" data-aos="zoom-out" data-aos-delay="700">
                <div class="flex items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-slate-100 group-hover:border-indigo-500 group-hover:shadow-md transition-all duration-300">
                    <div class="flex-shrink-0 w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 group-hover:text-indigo-700 transition-colors">Fleksibilitas dan Adaptabilitas</h3>
                </div>
            </div>

        </div>
    </div>
</section>

<section id="produk" class="py-16 md:py-24 bg-[#fcfcfc] min-h-screen">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-20">
            <div class="max-w-2xl" data-aos="fade-right">
                <h2 class="text-[#4f46e5] font-black uppercase tracking-[0.4em] text-[10px] mb-4 flex items-center gap-3">
                    <span class="w-12 h-[1px] bg-[#4f46e5]"></span>
                    Premium Selection
                </h2>
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 leading-[1.1]">
                    Produk <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Unggulan</span> Kami
                </h1>
            </div>
            <div class="md:text-right" data-aos="fade-left">
                <p class="text-slate-400 font-medium max-w-xs md:ml-auto leading-relaxed">
                    Koleksi pilihan dengan kualitas terbaik yang dirancang khusus untuk kebutuhan Anda.
                </p>
            </div>
        </div>

        <!-- Product Grid -->
        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">

            @foreach($produks as $item)
            <div class="group relative" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="relative overflow-hidden rounded-[2.5rem] aspect-[3/4] bg-white shadow-sm transition-all duration-700 group-hover:shadow-2xl group-hover:shadow-[#4f46e5]/10 group-hover:-translate-y-2">
                    <!-- Image Dinamis -->
                    <!-- Image Dinamis dengan Fancybox -->
                    <a href="{{ asset('uploads/produk/' . $item->gambar) }}"
                        data-fancybox="gallery"
                        data-caption="{{ $item->nama_produk }} - Rp{{ number_format($item->harga) }}">

                        <img src="{{ asset('uploads/produk/' . $item->gambar) }}"
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110"
                            alt="{{ $item->nama_produk }}">

                        <!-- Ikon Zoom (Opsional agar user tahu bisa diklik) -->
                        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                            </svg>
                        </div>
                    </a>

                    <!-- Overlay Details on Hover -->
                    <div class="absolute inset-x-0 bottom-0 p-8 translate-y-full group-hover:translate-y-0 transition-transform duration-500 bg-gradient-to-t from-[#4f46e5] via-[#4f46e5]/80 to-transparent">
                        <p class="text-white/80 text-sm mb-4 line-clamp-2">
                            {{ $item->deskripsi ?? 'Kualitas terbaik untuk kebutuhan Anda.' }}
                        </p>
                        <a href="{{ route('produk.detail', $item->slug) }}  " class="block w-full py-3 bg-white text-[#4f46e5] text-center font-bold rounded-xl text-sm hover:bg-slate-100 transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </div>

                <!-- Info Below Image -->
                <div class="mt-8 px-2">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-[#4f46e5] transition-colors leading-tight">
                            {{ $item->nama_produk }}
                        </h3>
                        <span class="text-lg font-black text-[#4f46e5]">
                            Rp{{ number_format($item->harga) }}
                        </span>
                    </div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">{{ $item->kategori }}</p>
                </div>
            </div>
            @endforeach

        </div>

        <!-- Footer Section -->
        <div class="mt-24 text-center" data-aos="fade-up" data-aos-delay="100">
            <a href="{{ route('produk.all') }}" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition-all duration-300 group">
                Selengkapnya
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>
</section>

{{-- BERITA --}}
<section id="berita" class="py-16 md:py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">

        <!-- Header Berita -->
        <div class=" mb-12 text-center">
            <h2 class="text-3xl md:text-4xl font-extrabold text-[#111827] tracking-tight">
                Info Terbaru
            </h2>
            <div class="w-20 h-1.5 bg-indigo-600 mx-auto mt-6 rounded-full"></div>
        </div>

        <!-- Carousel Wrapper -->
        <div class="relative group">
            <div class="owl-carousel owl-theme berita-carousel mb-12">
                @foreach ($artikels as $item)
                <div class="item p-2">
                    <div class="bg-white rounded-2xl border-2 border-slate-100 overflow-hidden transition-all duration-300 flex flex-col h-full">
                        <!-- Image Container -->
                        <div class="relative aspect-video overflow-hidden">
                            <a href="/detail/{{ $item->slug }}">
                                <img src="{{ asset('uploads/artikel/' . $item->image) }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                                    alt="{{ $item->judul }}">
                            </a>
                        </div>

                        <!-- Content Container -->
                        <div class="p-6 flex flex-col flex-grow">
                            <a href="/detail/{{ $item->slug }}" class="hover:text-[#144171] transition-colors">
                                <h4 class="text-xl font-bold text-slate-800 mb-3 leading-tight">
                                    {{ Str::limit(strip_tags($item->judul), 20) }}
                                </h4>
                            </a>

                            <div class="flex items-center gap-2 text-sm text-slate-400 mb-4 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $item->created_at }}
                            </div>

                            <p class="text-slate-600 text-sm leading-relaxed mb-6 line-clamp-3">
                                {{ Str::limit(strip_tags($item->desc), 100) }}
                            </p>

                            <div class="mt-auto">
                                <a href="/detail/{{ $item->slug }}" class="inline-flex items-center gap-2 text-gray-900 font-bold text-sm hover:gap-3 transition-all">
                                    Selengkapnya
                                    <span>&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Custom Navigation (Floating) -->
            <div class="hidden lg:block">
                <div class="custom-nav">
                    <button class="custom-prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="custom-next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
            <!-- Footer Berita -->
            <div class="text-center mt-8">
                <a href="/berita" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition-all duration-300 group">
                    Selengkapnya
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        var itemCount = $(".berita-carousel .item").length;

        $(".berita-carousel").owlCarousel({
            loop: itemCount > 1,
            margin: 10,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false
                },
                600: {
                    items: itemCount > 1 ? 2 : 1,
                    nav: false
                },
                1000: {
                    items: itemCount > 2 ? 3 : itemCount,
                    nav: false,
                    loop: itemCount > 3
                }
            },
            autoplay: itemCount > 1,
            autoplayTimeout: 3000,
            nav: false
        });

        $(".custom-next").click(function() {
            $(".owl-carousel").trigger("next.owl.carousel");
        });

        $(".custom-prev").click(function() {
            $(".owl-carousel").trigger("prev.owl.carousel");
        });
    });
</script>

{{-- Portofolio --}}
<div class="w-full py-16 md:py-24 bg-light">
    <!-- Header Section -->
    <div class="container mx-auto px-4 md:px-8 flex justify-between items-end mb-12">
        <div class="flex items-center gap-4">
            <!-- Stripe Putih (Aksen) -->
            <div class="w-2 h-10 bg-[#4f46e5] rounded-full"></div>
            <div>
                <h5 class="text-[#4f46e5] font-black uppercase tracking-[0.2em] text-xs mb-1">Karya Kami</h5>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900">Portofolio</h2>
            </div>
        </div>
        <div>
            <a href="/portofolio" class="inline-flex items-center gap-3 px-8 py-3 bg-gray-900 text-white rounded-full font-bold hover:bg-black transition-all duration-300 group">
                Lihat Semua
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transition-transform group-hover:translate-x-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </a>
        </div>
    </div>

    <!-- Gallery Grid -->
    <div class="container mx-auto px-4 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach ($photos as $photo)
            <div class="group bg-white rounded-[2rem] overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-500" data-aos="zoom-in">

                <!-- Image Container -->
                <div class="relative aspect-square overflow-hidden bg-slate-100">
                    <a href="{{ asset('/uploads/photo/' . $photo->image) }}"
                        data-fancybox="gallery"
                        data-caption="{{ $photo->judul }}"
                        class="block w-full h-full cursor-zoom-in">
                        <img src="{{ asset('/uploads/photo/' . $photo->image) }}"
                            alt="{{ $photo->judul }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </a>

                    <!-- Overlay saat Hover (Opsional) -->
                    <div class="absolute inset-0 bg-[#144171]/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center pointer-events-none">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#144171] shadow-xl">
                            <i class="fas fa-search-plus"></i>
                        </div>
                    </div>
                </div>

                <!-- Caption Section -->
                <div class="p-6 text-center">
                    <div class="inline-block bg-slate-50 px-6 py-2 rounded-full border border-slate-100 group-hover:border-[#144171]/20 group-hover:bg-blue-50 transition-colors">
                        <h5 class="text-[#11827] font-bold text-sm tracking-tight">
                            {{ $photo->judul }}
                        </h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Section Testimoni --}}
<section id="testimoni" class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Header Section -->
        <div class="text-center mb-20" data-aos="fade-up">
            <span class="inline-block px-4 py-1.5 mb-4 text-[10px] font-black uppercase tracking-[0.3em] text-[#4f46e5] bg-blue-50 rounded-full">
                Testimoni
            </span>
            <h2 class="text-4xl md:text-5xl font-black text-slate-900 mb-6 tracking-tight">
                Apa Kata <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Mereka</span>
            </h2>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed">
                Kepercayaan Anda adalah prioritas kami. Berikut adalah pengalaman tulus dari mitra yang telah tumbuh bersama solusi teknologi kami.
            </p>
        </div>

        <!-- Grid Testimoni -->
        <div class="relative group" data-aos="fade-up">
            <div class="owl-carousel owl-theme testimoni-carousel">

                @foreach ($testimonials as $testi )
                <div class="group relative bg-[#f8fafc] p-10 rounded-[3rem] border border-slate-100 hover:bg-white hover:shadow-[0_30px_60px_-15px_rgba(20,65,113,0.1)] transition-all duration-500" data-aos="fade-up" data-aos-delay="100">

                    <div class="absolute top-10 right-10 text-slate-200 group-hover:text-blue-100 transition-colors">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>

                    <!-- Konten -->
                    <div class="relative z-10">
                        @if($testi->judul_singkat)
                        <h4 class="text-lg font-bold text-slate-900 mb-2">{{ $testi->judul_singkat }}</h4>
                        <p class="text-slate-600 text-lg leading-relaxed mb-8 italic">
                            "{{ $testi['pesan'] }}"
                        </p>
                        @endif

                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-2xl overflow-hidden shadow-md">
                                <img src="{{ $testi->avatar ? asset('uploads/testimonials/' . $testi->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($testi->nama) }}"
                                    alt="{{ $testi->nama }}"
                                    class="w-full h-full object-cover">
                            </div>
                            <div>
                                <h4 class="font-black text-slate-900 leading-tight">
                                    {{ $testi->nama }}
                                </h4>
                                <p class="text-xs font-bold text-[#4f46e5] uppercase tracking-widest mt-1">
                                    {{ $testi->jabatan }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- custom navigation -->
            <div class="hidden lg-block">
                <div class="custom-nav">
                    <button class="custom-prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="custom-next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        // Hitung jumlah item testimonial yang ada
        var testiCount = $(".testimoni-carousel .group").length;

        var owl = $(".testimoni-carousel").owlCarousel({
            // Loop hanya aktif jika data lebih dari 1
            loop: testiCount > 1,
            margin: 20,
            nav: false,
            dots: true,
            autoplay: testiCount > 1, // Autoplay juga hanya aktif jika data banyak
            autoplayTimeout: 4000,
            responsive: {
                0: {
                    items: 1,
                    stagePadding: 30
                },
                768: {
                    items: testiCount > 1 ? 2 : 1 // Jika cuma 1 data, tampilkan 1 saja
                },
                1024: {
                    items: testiCount > 2 ? 3 : testiCount // Menyesuaikan jumlah data
                }
            }
        });
    });
</script>

<section id="contact" class="scroll-mt-20 min-h-screen flex items-center justify-center p-8 md:p-8 bg-light">

    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-12 gap-0 bg-white rounded-[2rem] overflow-hidden">

        <!-- Kolom Kiri: Informasi Produk & Ringkasan -->
        <div class="lg:col-span-4 bg-slate-900 p-8 md:p-12 text-white flex flex-col justify-between relative">
            <div class="relative z-10">
                <h3 class="text-indigo-400 font-bold text-sm uppercase tracking-widest mb-2">Order Summary</h3>
                <h2 class="text-3xl font-bold mb-6">Detail Pesanan Anda</h2>

                <div class="space-y-6">
                    <div class="flex gap-4 items-center p-4 bg-white/5 rounded-2xl border border-white/10">
                        <div class="w-16 h-16 bg-indigo-500/20 rounded-xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-400">Logistik</p>
                            <p class="font-semibold text-indigo-300 text-sm italic">Pengiriman cepat ke seluruh Indonesia</p>
                        </div>
                    </div>

                    <div class="p-4 border-l-4 border-indigo-500 bg-indigo-500/5">
                        <p class="text-xs text-slate-400 mb-1 leading-relaxed">Pastikan alamat pengiriman sudah benar untuk menghindari keterlambatan pengiriman oleh kurir.</p>
                    </div>
                </div>
            </div>

            <div class="mt-12 relative z-10">
                <p class="text-sm text-slate-400 mb-4 italic">Butuh bantuan cepat?</p>
                <a href="#" class="flex items-center gap-3 text-white hover:text-emerald-400 transition-colors duration-300">
                    <div class="p-2 bg-emerald-500 rounded-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                        </svg>
                    </div>
                    <span class="font-bold">Konfirmasi via WhatsApp</span>
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Form Pemesanan -->
        <div class="lg:col-span-8 p-8 md:p-12">
            <h2 class="text-2xl font-bold text-slate-800 mb-8 flex items-center gap-3">
                <span class="w-8 h-1 bg-indigo-600 rounded-full"></span>
                Formulir Pemesanan
            </h2>
            @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-600 rounded-2xl flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
            @endif
            <form action="{{ route('pesan.kirim') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2 space-y-2 mb-4">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pilih Produk</label>
                    <select name="produk" required class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none cursor-pointer">
                        <option value="" disabled selected>Pilih Barang...</option>

                        @foreach($list_produk as $p)
                        <option value="{{ $p->nama_produk }} - Rp {{ number_format($p->harga, 0, ',', '.') }}">
                            {{ $p->nama_produk }} - Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </option>
                        @endforeach

                    </select>
                </div>
                <!-- Jumlah Barang -->
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Jumlah (Qty)</label>
                    <input type="number" name="qty" min="1" value="1" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                </div>

                <!-- Input Tanggal Pengiriman -->
                <div class="space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tanggal Pengiriman</label>
                    <div class="relative">
                        <input type="date" name="tanggal_kirim"
                            class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none text-slate-600 appearance-none">
                        <!-- Ikon Kalender Kustom (Opsional jika ingin menutupi ikon default browser) -->
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Data Diri -->
                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nama</label>
                        <input type="text" name="nama" placeholder="Masukkan nama lengkap" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Perusahaan</label>
                        <input type="text" name="perusahaan" placeholder="Masukkan nama perusahaan" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                    </div>
                </div>

                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                        <input type="email" name="mail" placeholder="Masukkan email" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                        <input type="tel" name="whatsapp" placeholder="0812xxxx" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                    </div>
                </div>

                <!-- Alamat Lengkap -->
                <div class="md:col-span-2 space-y-2">
                    <label class="text-[11px] font-bold text-slate-400 uppercase tracking-widest ml-1">Pesan</label>
                    <textarea name="pesan" rows="3" placeholder="Masukkan pesan Anda" class="w-full px-5 py-3.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none resize-none"></textarea>
                </div>

                <div class="md:col-span-2 mt-4">
                    @csrf
                    <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl transition-all flex items-center justify-center gap-3 active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Kirim Pesan
                    </button>
                    <p class="text-[10px] text-center text-slate-400 mt-4 italic">Pemesanan ini akan diproses dalam 1x24 jam setelah pembayaran dikonfirmasi.</p>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- JavaScript Fancybox -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>
<!-- Konfigurasi Tailwind diletakkan SEBELUM script CDN -->
<script>
    window.tailwind.config = {
        corePlugins: {
            preflight: false, // Menghindari reset total CSS Bootstrap
        },
        blocklist: ["container", "collapse", "hidden", "dropdown"], // Tambahkan 'hidden' ke daftar blokir
    }
</script>
<style>
    /* Menghilangkan flash Alpine.js */
    [x-cloak] {
        display: none !important;
    }

    /* PAKSA: Pastikan Navbar Bootstrap tidak tersembunyi oleh Tailwind */
    .navbar-collapse.collapse:not(.show) {
        display: none !important;
    }

    /* Jika di layar besar, pastikan menu tampil */
    @media (min-width: 992px) {
        .navbar-expand-lg .navbar-collapse {
            display: flex !important;
            visibility: visible !important;
        }
    }

    .tab-transition {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
@endsection