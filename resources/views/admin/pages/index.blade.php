@extends('layouts.admin')

@section('title', 'Kelola Halaman')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Dashboard</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Static Pages</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Manajemen Halaman</h1>
            <p class="text-slate-500 mt-2 font-medium">Buat dan kelola halaman statis seperti 'Tentang Kami', 'Kebijakan Privasi', dll.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ url('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus mr-2"></i> Buat Page Baru
            </a>
        </div>
    </div>

    @if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-10 right-10 z-50">
        <div class="bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce-short">
            <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-xs"></i>
            </div>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if (session('error'))
    <div x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 5000)"
        class="fixed bottom-10 right-10 z-50">

        <div class="bg-rose-500 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce-short">

            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-xs"></i>
            </div>

            <div>
                <p class="font-bold text-sm">
                    {{ session('error') }}
                </p>
                <p class="text-xs text-rose-100 mt-1">
                    Hapus menu yang menggunakan page ini terlebih dahulu.
                </p>
            </div>

            <button @click="show = false"
                class="ml-2 text-white/70 hover:text-white transition">
                <i class="fas fa-times"></i>
            </button>

        </div>
    </div>
    @endif

    <div class="bg-white p-4 rounded-[2rem] shadow-sm border border-slate-100 mb-8 flex flex-col md:flex-row gap-4 items-center">
        <div class="relative w-full md:w-96">
            <form action="" method="GET" class="relative group">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                <input type="text" name="search"
                    placeholder="Cari judul halaman..."
                    class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none text-slate-600 font-medium">
            </form>
        </div>
        <div class="flex gap-2">
            <span class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl text-xs font-bold uppercase tracking-widest">Total: {{ $pages->total() }} Page</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($pages as $page)
        <div class="group bg-white rounded-[2.5rem] p-2 border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-indigo-100 transition-all duration-500">
            <div class="relative bg-slate-50 rounded-[2rem] p-8 min-h-[200px] flex flex-col justify-between overflow-hidden">

                <div class="absolute top-6 right-6">
                    @if($page->status == 'publish')
                    <span class="px-4 py-1.5 bg-emerald-500 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-emerald-200">
                        Published
                    </span>
                    @else
                    <span class="px-4 py-1.5 bg-slate-200 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full">
                        Draft
                    </span>
                    @endif
                </div>

                <i class="fas fa-file-alt absolute -bottom-4 -right-4 text-8xl text-slate-100 group-hover:text-indigo-50 transition-colors duration-500"></i>

                <div class="relative z-10">
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-[0.2em] mb-2">Static Page</p>
                    <h3 class="text-xl font-extrabold text-slate-800 leading-tight group-hover:text-indigo-600 transition-colors line-clamp-2">
                        {{ $page->title }}
                    </h3>
                    <div class="flex items-center mt-3 text-slate-400">
                        <i class="fas fa-link text-[10px] mr-2"></i>
                        <span class="text-xs font-medium truncate italic">/{{ $page->slug }}</span>
                    </div>
                </div>

                <div class="relative z-10 mt-6 pt-6 border-t border-slate-200/60 flex items-center justify-between">
                    <div class="flex flex-col">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">Terakhir Update</span>
                        <span class="text-xs font-bold text-slate-600">{{ $page->updated_at->format('d M Y') }}</span>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ url($page->slug) }}" target="_blank" class="w-10 h-10 bg-white shadow-sm border border-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:text-indigo-600 transition-all" title="Lihat Halaman">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="w-10 h-10 bg-white shadow-sm border border-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:text-amber-500 transition-all" title="Edit Halaman">
                            <i class="fas fa-edit text-sm"></i>
                        </a>
                        <form action="{{ route('admin.pages.destroy', $page->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="w-10 h-10 bg-white shadow-sm border border-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:text-rose-500 transition-all btn-delete" title="Hapus">
                                <i class="fas fa-trash-alt text-sm"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="px-8 py-4 flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Digunakan di Menu?</span>
                @if($page->menus()->exists())
                <span class="flex items-center text-emerald-500 text-[10px] font-bold uppercase tracking-widest">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse mr-2"></span> Ya
                </span>
                @else
                <span class="text-slate-300 text-[10px] font-bold uppercase tracking-widest">Tidak</span>
                @endif
            </div>
        </div>
        @empty

        <div class="col-span-full py-32 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-center">

            <div class="w-24 h-24 bg-white rounded-3xl shadow-sm flex items-center justify-center text-slate-200 mb-8">
                <i class="fas fa-file-invoice text-4xl"></i>
            </div>

            @if(request('search'))

            <h3 class="text-slate-800 font-black text-2xl">
                Page tidak ditemukan
            </h3>

            <p class="text-slate-400 mt-3 max-w-sm font-medium">
                Tidak ada hasil untuk pencarian
                "<span class='font-bold text-slate-600'>{{ request('search') }}</span>"
            </p>

            @else

            <h3 class="text-slate-800 font-black text-2xl">
                Belum ada Halaman Statis
            </h3>

            <p class="text-slate-400 mt-3 max-w-sm font-medium">
                Halaman seperti Syarat & Ketentuan atau Tentang Kami membantu website terlihat lebih profesional.
            </p>

            <a href="{{ route('admin.pages.create') }}"
                class="mt-8 px-8 py-3 bg-indigo-600 text-white rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">

                Buat Halaman Pertama
            </a>

            @endif
            @endforelse
        </div>

        <div class="mt-16 flex justify-center">
            {{ $pages->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');

                Swal.fire({
                    title: 'Hapus Halaman?',
                    text: "Halaman yang dihapus tidak bisa diakses oleh pengunjung lagi.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Ya, Hapus Tetap',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-[2.5rem] p-10',
                        title: 'text-2xl font-black text-slate-800',
                        confirmButton: 'rounded-2xl px-6 py-3 font-bold',
                        cancelButton: 'rounded-2xl px-6 py-3 font-bold'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    <style>
        .animate-bounce-short {
            animation: bounce-short 1s ease-in-out infinite;
        }

        @keyframes bounce-short {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }
    </style>
    @endsection