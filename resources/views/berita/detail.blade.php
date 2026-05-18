@extends('layouts.layouts')

@section('title')
{{ $artikel->judul }} -
@endsection

@section('meta')
<meta property="og:title" content="{{ $artikel->judul }}">
<meta property="og:description" content="{{ Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($artikel->desc))), 200) }}">
<meta property="og:image" content="{{ asset('uploads/artikel/' . $artikel->image) }}">
<meta property="og:url" content="{{ url()->current() }}">
@endsection

@section('content')
<main class="bg-white min-h-screen pb-20">
    <!-- Hero Header: Judul Besar & Background Halus -->
    <header class="pt-16 pb-12 bg-slate-50/50 border-b border-slate-100">
        <div class="container mx-auto px-4 max-w-4xl">
            <nav class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-slate-400 mb-8">
                <a href="{{ route('home') }}" class="hover:text-[#144171]">Home</a>
                <span class="text-slate-300">/</span>
                <a href="/berita" class="hover:text-[#144171]">Berita</a>
            </nav>

            <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-[1.1] mb-6">
                {{ $artikel->judul }}
            </h1>

            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#144171] flex items-center justify-center text-white font-bold text-sm">
                        {{ substr($artikel->judul, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800">Admin</p>
                        <p class="text-xs text-slate-500">{{ $artikel->created_at->locale('id')->translatedFormat('d F Y') }}</p>
                    </div>
                </div>
                <div class="h-8 w-[1px] bg-slate-200 hidden sm:block"></div>
                <p class="text-xs font-medium text-slate-400 hidden sm:block">
                    <i class="far fa-clock mr-1"></i> 3 Menit Baca
                </p>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 mt-12">
        <div class="flex flex-col lg:flex-row gap-16 max-w-6xl mx-auto">

            <!-- Konten Utama -->
            <div class="lg:w-2/3">
                <!-- Gambar Utama dengan Frame Modern -->
                <div class="mb-12 group">
                    <div class="relative overflow-hidden rounded-[2rem] shadow-2xl shadow-slate-200">
                        <img src="{{ asset('uploads/artikel/' . $artikel->image) }}"
                            class="w-full h-auto object-cover transition-transform duration-1000 group-hover:scale-105"
                            alt="{{ $artikel->judul }}">
                    </div>
                    @if($artikel->caption)
                    <p class="mt-4 text-center text-sm text-slate-400 italic font-serif">
                        {{ $artikel->caption }}
                    </p>
                    @endif
                </div>

                <!-- Isi Artikel -->
                <article class="prose prose-lg prose-slate max-w-none 
                                prose-p:text-slate-600 prose-p:leading-relaxed 
                                prose-headings:text-slate-900 prose-headings:font-black
                                prose-strong:text-slate-900 prose-a:text-[#144171]
                                prose-img:rounded-3xl prose-blockquote:border-[#144171]
                                prose-blockquote:bg-slate-50 prose-blockquote:py-2 prose-blockquote:px-6">
                    {!! nl2br($artikel->desc) !!}
                </article>

                <!-- Share Section Minimalis -->
                <div class="mt-16 pt-8 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div class="flex gap-2">
                            @foreach(['facebook', 'twitter', 'whatsapp'] as $social)
                            <a href="#" class="w-12 h-12 rounded-full border border-slate-100 flex items-center justify-center text-slate-400 hover:border-[#144171] hover:text-[#144171] transition-all">
                                <i class="fab fa-{{ $social }}"></i>
                            </a>
                            @endforeach
                        </div>
                        <button onclick="window.print()" class="text-sm font-bold text-slate-400 hover:text-slate-800 transition-colors flex items-center gap-2">
                            <i class="fas fa-print"></i> Cetak Artikel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Minimalis -->
            <aside class="lg:w-1/3 space-y-12">
                <!-- Widget: Berita Populer -->
                <div>
                    <h3 class="text-xs uppercase tracking-[0.2em] font-black text-[#144171] mb-8 flex items-center gap-3">
                        Berita Terkait
                        <span class="h-[2px] w-8 bg-[#144171]"></span>
                    </h3>
                    <div class="space-y-8">
                        @foreach ($beritaLainnya as $berita)
                        <a href="/detail/{{ $berita->slug }}" class="group block">
                            <div class="flex gap-4">
                                <div class="w-20 h-20 rounded-2xl overflow-hidden flex-shrink-0 bg-slate-100">
                                    <img src="{{ asset('uploads/artikel/' . $berita->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="flex flex-col justify-center">
                                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-[#144171] line-clamp-2 leading-snug transition-colors">
                                        {{ $berita->judul }}
                                    </h4>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase mt-2 tracking-wider">
                                        {{ $berita->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Widget: Newsletter/Aksi -->
                <div class="p-8 rounded-[2rem] bg-[#144171] text-white overflow-hidden relative group">
                    <div class="relative z-10">
                        <h4 class="text-xl font-bold mb-2">Ingin Berlangganan?</h4>
                        <p class="text-blue-100 text-sm mb-6">Dapatkan informasi terbaru langsung ke email Anda setiap minggu.</p>
                        <form class="space-y-3">
                            <input type="email" placeholder="Email Anda" class="w-full px-4 py-3 rounded-xl bg-white/10 border border-white/20 text-white placeholder-white/50 outline-none focus:bg-white/20 transition-all">
                            <button class="w-full py-3 bg-white text-[#144171] font-bold rounded-xl hover:bg-blue-50 transition-colors">Daftar Sekarang</button>
                        </form>
                    </div>
                    <!-- Variasi Dekorasi -->
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all"></div>
                </div>
            </aside>

        </div>
    </div>
</main>

<!-- Injeksi script khusus konten -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Otomatis membuat gambar di dalam artikel menjadi zoomable
        const contentImages = document.querySelectorAll('.prose img');
        contentImages.forEach(img => {
            img.classList.add('cursor-pointer', 'hover:opacity-95', 'transition-all');
            img.addEventListener('click', () => window.open(img.src, '_blank'));
        });
    });
</script>
@endsection