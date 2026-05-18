@extends('layouts.layouts')

@section('title', $page->title)

@section('content')
<div class="bg-white">
    <div class="relative w-full h-[40vh] md:h-[60vh] overflow-hidden bg-slate-900">
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="container mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-6xl font-black text-white tracking-tight drop-shadow-lg">
                    {{ $page->title }}
                </h1>
                <div class="mt-4 flex items-center justify-center gap-2">
                    <span class="h-1 w-12 bg-indigo-500 rounded-full"></span>
                    <p class="text-indigo-100 uppercase tracking-[0.3em] text-xs font-bold">Informasi Halaman</p>
                    <span class="h-1 w-12 bg-indigo-500 rounded-full"></span>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-16 max-w-4xl">
        @if($page->image)
        <div class="container mx-auto px-4 py-16 max-w-4xl">
            <img src="{{ asset('storage/' . $page->image) }}"
                alt="{{ $page->title }}"
                loading="lazy"
                class="mx-auto rounded-[2.5rem] max-h-[400px] object-cover">
        </div>
        @else
        {{-- Placeholder jika tidak ada gambar --}}
        <div class="w-full h-full bg-gradient-to-br from-indigo-600 to-violet-700 opacity-40"></div>
        @endif
        <article class="md:text-lg text-gray-600 prose prose-lg md:prose-xl prose-slate max-w-none prose-headings:font-black prose-headings:tracking-tight prose-indigo prose-img:rounded-3xl prose-img:shadow-xl">

            {{-- Menggunakan {!! !!} karena konten berasal dari Rich Text Editor (Summernote) --}}
            {!! $page->content !!}

        </article>

        <div class="mt-20 pt-10 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-4 text-slate-400">
                <i class="far fa-clock"></i>
                <span class="text-sm font-medium">Terakhir diperbarui: {{ $page->updated_at->format('d M Y') }}</span>
            </div>

            <div class="flex gap-3">
                <button onclick="window.print()" class="p-3 text-slate-400 hover:text-indigo-600 transition-colors" title="Cetak Halaman">
                    <i class="fas fa-print"></i>
                </button>
                <button onclick="copyToClipboard()" class="p-3 text-slate-400 hover:text-indigo-600 transition-colors" title="Bagikan">
                    <i class="fas fa-share-alt"></i>
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Script tambahan untuk fitur Share --}}
<script>
    function copyToClipboard() {
        navigator.clipboard.writeText(window.location.href);
        alert("Link halaman berhasil disalin!");
    }
</script>

<style>
    /* Mengatasi styling dari Summernote agar tetap rapi di Tailwind */
    .prose img {
        margin-left: auto;
        margin-right: auto;
    }

    .prose blockquote {
        border-left-color: #4f46e5;
        font-style: italic;
        color: #475569;
    }
</style>
@endsection