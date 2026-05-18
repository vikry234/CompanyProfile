@extends('layouts.layouts')

@section('title', 'Berita & Artikel Terkini')

@section('content')

{{-- SECTION BERITA --}}
<section id="berita" class="py-32 bg-[#f8fafc] min-h-screen">
  <div class="container mx-auto px-4 max-w-7xl">

    <!-- HEADER & PENCARIAN -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-20">

      <nav class="flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.3em] text-[#4f46e5] mb-4">
        <span class="w-8 h-[1px] bg-[#4f46e5]"></span>
        Warta Terbaru
      </nav>
      <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight">
        Jelajahi <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Berita.</span>
      </h1>

      <div class="w-full max-w-md">
        <form action="{{ route('search') }}" method="GET">
          <div class="group relative">
            <input type="text"
              class="w-full pl-6 pr-16 py-4 rounded-2xl bg-white border border-slate-200 outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-[#4f46e5] transition-all text-slate-600 shadow-sm"
              name="query"
              placeholder="Cari artikel..."
              value="{{ request('query') }}">
            <button type="submit"
              class="absolute right-2 top-2 bottom-2 px-5 bg-[#4f46e5] text-white rounded-xl hover:bg-[#0d2a4a] transition-all flex items-center justify-center">
              <i class="fas fa-search"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

    {{-- KONDISI 1: DATA TIDAK DITEMUKAN SAAT SEARCH --}}
    @if($artikels->count() == 0 && request('query'))
    <div class="text-center py-24 bg-white rounded-[3rem] border border-slate-100 shadow-sm">
      <div class="relative inline-block mb-8">
        <div class="text-[120px] font-black text-slate-50 leading-none">404</div>
        <div class="absolute inset-0 flex items-center justify-center">
          <i class="fas fa-search-minus text-4xl text-slate-200"></i>
        </div>
      </div>
      <h4 class="text-2xl font-bold text-slate-800 mb-2">
        Pencarian <span class="text-[#4f46e5]">"{{ request('query') }}"</span> Nihil
      </h4>
      <p class="text-slate-500 mb-10">Coba gunakan kata kunci yang lebih umum atau periksa ejaan Anda.</p>
      <a href="/berita" class="inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-slate-900 text-white font-bold hover:bg-black transition-all">
        <i class="fas fa-sync-alt text-xs"></i>
        Tampilkan Semua Berita
      </a>
    </div>

    {{-- KONDISI 2: DATA DITEMUKAN --}}
    @elseif($artikels->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
      @foreach ($artikels as $item)
      <article class="group bg-white rounded-[2.5rem] overflow-hidden border border-slate-100  hover:-translate-y-2 transition-all duration-500">

        <!-- Media Wrapper -->
        <!-- Media Wrapper -->
        <div class="relative aspect-[16/10] overflow-hidden rounded-t-[2.5rem] isolation-auto">
          <img src="{{ asset('uploads/artikel/' . $item->image) }}"
            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 will-change-transform"
            style="backface-visibility: hidden; -webkit-backface-visibility: hidden;"
            alt="{{ $item->judul }}">

          <div class="absolute top-6 left-6">
            <span class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-xl text-[10px] font-black uppercase tracking-widest text-[#144171] shadow-sm">
              Berita
            </span>
          </div>
        </div>

        <!-- Content Wrapper -->
        <div class="p-8">
          <div class="flex items-center gap-3 text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-4">
            <i class="far fa-calendar-alt text-[#4f46e5]"></i>
            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
          </div>

          <a href="/detail/{{ $item->slug }}">
            <h4 class="text-xl font-bold text-slate-800 leading-snug group-hover:text-[#4f46e5] transition-colors mb-4 line-clamp-2">
              {{ $item->judul }}
            </h4>
          </a>

          <p class="text-slate-500 text-sm leading-relaxed mb-8 line-clamp-3">
            {{ Str::limit(strip_tags($item->desc), 120) }}
          </p>

          <div class="pt-6 border-t border-slate-50">
            <a href="/detail/{{ $item->slug }}" class="inline-flex items-center gap-2 font-black text-[11px] uppercase tracking-widest text-[#4f46e5] group/link">
              Baca Selengkapnya
              <span class="w-8 h-[2px] bg-[#4f46e5] transition-all group-hover/link:w-12"></span>
            </a>
          </div>
        </div>
      </article>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-16 flex justify-center [&>nav]:inline-flex">
      {{ $artikels->onEachSide(1)->links('pagination::simple-tailwind') }}
    </div>

    {{-- KONDISI 3: DATABASE KOSONG --}}
    @else
    <div class="text-center py-32">
      <div class="w-24 h-24 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-newspaper text-3xl text-slate-300"></i>
      </div>
      <p class="text-slate-400 font-medium italic">Belum ada berita yang diterbitkan untuk saat ini.</p>
    </div>
    @endif

  </div>
</section>

@endsection