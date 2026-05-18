@extends('layouts.layouts')

@section('title', 'Profil Perusahaan -')

@section('content')

{{-- Hero Section Profile --}}
<section id="profile" class="py-16 md:py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-4 max-w-6xl">
        <div class="text-center">
            {{-- Badge --}}
            <span class="inline-block px-4 py-1.5 mb-6 text-[10px] font-black uppercase tracking-[0.3em] text-indigo-600 bg-indigo-50 rounded-full">
                Tentang Kami
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-6xl font-black text-slate-900 mb-6 md:mb-8 tracking-tight leading-tight px-2">
                Membangun Masa Depan <br class="hidden sm:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-indigo-400">Melalui Inovasi Digital.</span>
            </h1>

            <div class="relative max-w-4xl mx-auto px-4">
                {{-- Dekorasi Quote Mark (Disesuaikan ukurannya untuk mobile) --}}
                <div class="absolute -top-4 -left-2 md:-top-6 md:-left-4 text-slate-100 text-6xl md:text-8xl font-serif select-none opacity-50">“</div>

                <p class="text-slate-500 text-base md:text-xl leading-relaxed font-medium relative z-10">
                    Kami adalah tim profesional IT yang berdedikasi untuk memberikan solusi teknologi terbaik bagi instansi dan pelaku usaha. Dengan semangat kolaborasi, kami percaya bahwa setiap tantangan digital adalah peluang untuk menciptakan dampak positif yang nyata bagi kemajuan Nusantara.
                </p>

                <div class="absolute -bottom-8 -right-2 md:-bottom-10 md:-right-4 text-slate-100 text-6xl md:text-8xl font-serif select-none opacity-50 rotate-180">“</div>
            </div>
        </div>
    </div>
</section>

{{-- Vision & Mission Section --}}
<section id="visi-misi" class="py-16 md:py-24 bg-[#f8fafc]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-20 max-w-7xl">
        {{-- Gap disesuaikan: 8 untuk mobile, 12 untuk desktop --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-stretch">

            {{-- Visi --}}
            <div class="group bg-white p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] border border-slate-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_50px_-10px_rgba(79,70,229,0.1)] transition-all duration-500">
                <div class="mb-6 md:mb-10 flex items-center gap-4 md:gap-5">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-indigo-600 rounded-xl md:rounded-2xl flex items-center justify-center text-white group-hover:rotate-6 transition-transform">
                        <i class="fas fa-eye text-lg md:text-xl"></i>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Visi Kami</h2>
                </div>

                <div class="relative">
                    <p class="text-slate-600 text-lg md:text-xl leading-relaxed font-semibold italic">
                        "Menjadi mitra teknologi terpercaya yang menghadirkan solusi digital inovatif, profesional, dan inklusif untuk mendorong kemajuan instansi serta pelaku usaha di seluruh Nusantara."
                    </p>
                </div>
            </div>

            {{-- Misi --}}
            <div class="group bg-white p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] border border-slate-100 shadow-[0_10px_40px_-15px_rgba(0,0,0,0.03)] hover:shadow-[0_20px_50px_-10px_rgba(79,70,229,0.1)] transition-all duration-500">
                <div class="mb-6 md:mb-10 flex items-center gap-4 md:gap-5">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-slate-900 rounded-xl md:rounded-2xl flex items-center justify-center text-white group-hover:-rotate-6 transition-transform">
                        <i class="fas fa-bullseye text-lg md:text-xl"></i>
                    </div>
                    <h2 class="text-2xl md:text-3xl font-black text-slate-900 tracking-tight">Misi Kami</h2>
                </div>

                <ul class="space-y-4 md:space-y-6">
                    @php
                    $misi = [
                    'Mengembangkan sistem informasi berbasis web yang fungsional dan aman.',
                    'Menyediakan layanan konsultasi teknologi yang jujur dan transparan.',
                    'Memberikan harga kompetitif tanpa mengurangi kualitas hasil akhir.',
                    'Terus berinovasi mengikuti perkembangan teknologi terbaru.'
                    ];
                    @endphp

                    @foreach($misi as $m)
                    <li class="flex items-start gap-3 md:gap-4 group/item">
                        <div class="mt-1 w-5 h-5 rounded-full bg-indigo-50 flex items-center justify-center flex-shrink-0 group-hover/item:bg-indigo-600 transition-colors">
                            <i class="fas fa-check text-[8px] md:text-[10px] text-indigo-600 group-hover/item:text-white transition-colors"></i>
                        </div>
                        <span class="text-slate-600 text-sm md:text-base font-medium leading-relaxed group-hover/item:text-slate-900 transition-colors">
                            {{ $m }}
                        </span>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</section>

@endsection