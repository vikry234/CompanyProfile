@extends('layouts.admin')

@section('title', 'Kelola Artikel')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Admin</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Manajemen Konten</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Manajemen Artikel</h1>
            <p class="text-slate-500 mt-2 font-medium">Tulis, edit, dan kelola semua publikasi berita atau blog Anda.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ route('blog.create') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus-circle mr-2"></i> Buat Artikel Baru
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-newspaper"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Total Publikasi</p>
                <p class="text-xl font-black text-slate-800">{{ $artikels->total() }} <span class="text-xs font-medium text-slate-500 italic">Artikel</span></p>
            </div>
        </div>

        <div class="md:col-span-2 bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <form action="" method="GET" class="relative group">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                <input type="text" name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul artikel atau konten..."
                    class="w-full border-0 bg-slate-50 pl-11 pr-4 py-2.5 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none text-slate-600 font-medium">
            </form>
        </div>
    </div>

    @if (session()->has('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed bottom-10 right-10 z-50">
        <div class="bg-slate-900 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-center gap-4 animate-bounce-short">
            <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-xs"></i>
            </div>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100">
                        <th class="px-8 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em] w-16">#</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Visual</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Detail Konten</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em] text-center">Status</th>
                        <th class="px-8 py-5 text-right text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Navigasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php
                    $startNumber = ($artikels->currentPage() - 1) * $artikels->perPage() + 1;
                    @endphp

                    @forelse ($artikels as $artikel)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-5 text-sm font-bold text-slate-300">{{ $startNumber++ }}</td>
                        <td class="px-6 py-5">
                            <div class="relative w-20 h-14 shrink-0 rounded-xl overflow-hidden shadow-sm border border-slate-100 group-hover:scale-105 transition-transform">
                                <img src="{{ asset('uploads/artikel/' . $artikel->image) }}" class="w-full h-full object-cover">
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <h4 class="font-bold text-slate-800 text-base group-hover:text-indigo-600 transition-colors line-clamp-1">{{ $artikel->judul }}</h4>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="flex items-center text-[10px] font-bold text-slate-400">
                                    <i class="far fa-calendar-alt mr-1.5"></i> {{ $artikel->created_at->format('d M, Y') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase tracking-tighter border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Terbit
                            </span>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center justify-end gap-2 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('blog.edit', $artikel->id) }}" class="p-2.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Edit Konten">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="p-2.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all btn-delete"
                                    data-url="{{ route('blog.destroy', $artikel->id) }}" title="Hapus Artikel">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <img src="https://illustrations.popsy.co/slate/folder-is-empty.svg" style="height: 140px;" class="mb-4">
                                <h3 class="text-slate-800 font-bold text-lg">Belum Ada Artikel</h3>
                                <p class="text-slate-400 text-sm font-medium">Mulai tulis cerita atau berita pertama Anda hari ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($artikels->hasPages())
        <div class="bg-slate-50/50 px-8 py-4 border-t border-slate-100 flex justify-center">
            {{ $artikels->links() }}
        </div>
        @endif
    </div>
</div>

<style>
    @keyframes bounce-short {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-bounce-short {
        animation: bounce-short 0.5s ease-out 1;
    }

    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.getAttribute('data-url');

            Swal.fire({
                title: 'Hapus Artikel?',
                text: "Konten ini akan dihapus permanen dan tidak bisa dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus Artikel',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-5 py-3 font-bold',
                    cancelButton: 'rounded-xl px-5 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Membuat form dinamis untuk submit DELETE
                    const form = document.createElement('form');
                    form.action = url;
                    form.method = 'POST';
                    form.innerHTML = `
                        @csrf
                        @method('DELETE')
                    `;
                    document.body.appendChild(form);
                    form.submit();
                }
            })
        });
    });
</script>
@endsection