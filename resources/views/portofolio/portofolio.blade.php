@extends('layouts.layouts')

@section('title', 'Portofolio -')

@section('content')

<section id="portofolio" class="py-32 bg-[#f8fafc] min-h-screen">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Judul & Deskripsi -->
        <div class="text-center mb-20">
            <nav class="flex items-center justify-center gap-2 text-[10px] font-black uppercase tracking-[0.3em] text-[#4f46e5] mb-4">
                <span class="w-8 h-[1px] bg-[#4f46e5]"></span>
                Showcase
                <span class="w-8 h-[1px] bg-[#4f46e5]"></span>
            </nav>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 mb-6 tracking-tight">
                Karya <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Terbaik Kami.</span>
            </h1>
            <p class="text-slate-500 text-lg max-w-2xl mx-auto leading-relaxed font-medium">
                Kumpulan proyek yang telah kami kerjakan dengan dedikasi tinggi dan standar profesionalisme untuk kepuasan mitra kami.
            </p>
        </div>

        <!-- Grid Portofolio -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach ($photos as $photo)
            <div class="group relative bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.03)] hover:shadow-[0_30px_60px_-15px_rgba(20,65,113,0.15)] hover:-translate-y-2 transition-all duration-500">

                <!-- Media Wrapper -->
                <div class=" relative aspect-[4/5] overflow-hidden isolation-auto">
                    <a href="{{ asset('/uploads/photo/' . $photo->image) }}" data-fancybox="gallery" data-caption="{{ $photo->judul }}" class="block w-full h-full">
                        <img src="{{ asset('/uploads/photo/' . $photo->image) }}"
                            loading="lazy"
                            alt="{{ $photo->judul }}"
                            class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 will-change-transform"
                            style="backface-visibility: hidden; -webkit-backface-visibility: hidden;">

                        <!-- Overlay saat Hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#4f46e5]/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end justify-center p-10">
                            <span class="w-12 h-12 rounded-full bg-white flex items-center justify-center text-[#4f46e5] shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <i class="fas fa-search-plus"></i>
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Footer Card (Judul) -->
                <div class="p-8 text-center bg-white relative">
                    <div class="inline-block px-6 py-2 rounded-2xl bg-blue-50 text-[#4f46e5] font-black text-xs uppercase tracking-widest transition-colors group-hover:bg-[#4f46e5] group-hover:text-white">
                        {{ $photo->judul }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-16 flex justify-center [&>nav]:inline-flex">
            {{ $photos->onEachSide(1)->links('pagination::simple-tailwind') }}
        </div>
    </div>
</section>

<!-- CSS Fancybox Customization -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css">
<style>
    /* Custom Fancybox Overlay */
    .fancybox-bg {
        background: rgba(10, 25, 47, 0.95);
    }

    .fancybox-caption {
        background: transparent;
        text-align: center;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.2em;
    }
</style>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

@endsection