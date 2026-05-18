@extends('layouts.admin')

@section('page-title', 'Kelola Produk')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Admin</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Katalog Produk</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Produk</h1>
            <p class="text-slate-500 mt-2 font-medium">Atur inventaris, harga, dan tampilan produk website Anda.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <!-- <button class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                <i class="fas fa-file-export mr-2 text-slate-400"></i> Export
            </button> -->
            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ route('produk.create') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-boxes"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-tighter">Total Produk</p>
                <p class="text-xl font-black text-slate-800">{{ $produks->count() }} <span class="text-xs font-medium text-slate-500 italic">Items</span></p>
            </div>
        </div>

        <div class="md:col-span-2 bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
            <form action="" method="GET" class="relative group">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo-500 transition-colors"></i>
                <input type="text" name="search"
                    placeholder="Cari nama produk, kategori, atau deskripsi..."
                    class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all outline-none text-slate-600 font-medium">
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
                        <th class="px-8 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Informasi Produk</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Kategori</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Harga Satuan</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em] text-center">Status</th>
                        <th class="px-8 py-5 text-right text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Navigasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($produks as $item)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-5">
                            <div class="flex items-center gap-5">
                                <div class="relative w-14 h-14 shrink-0 rounded-2xl overflow-hidden shadow-md group-hover:rotate-3 transition-transform duration-300">
                                    <img src="{{ asset('uploads/produk/' . $item->gambar) }}" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-base group-hover:text-indigo-600 transition-colors">{{ $item->nama_produk }}</h4>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded uppercase tracking-tighter">SKU-{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 text-[10px] font-black uppercase tracking-widest rounded-full border border-indigo-100 shadow-sm">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-black text-slate-700 text-base">
                            <span class="text-xs font-bold text-slate-400 mr-0.5 font-sans">Rp</span>{{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex justify-center">
                                <span class="flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase tracking-tighter border border-emerald-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Aktif
                                </span>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center justify-end gap-3 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('produk.edit', $item->id) }}" class="p-2.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="p-2.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all btn-delete-produk"
                                    data-id="{{ $item->id }}"
                                    data-url="{{ route('produk.delete', $item->id) }}"
                                    title="Hapus Produk">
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
                                <h3 class="text-slate-800 font-bold text-lg">Belum Ada Produk</h3>
                                <p class="text-slate-400 text-sm font-medium">Mulai tambahkan produk baru Anda hari ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($produks->hasPages())
        <div class="bg-slate-50/50 px-8 py-4 border-t border-slate-100">
            {{ $produks->links() }}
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

    /* Sembunyikan navigasi asli jika tidak sedang hover untuk kesan bersih */
    @media (min-width: 1024px) {
        .group:hover .group-hover\:opacity-100 {
            opacity: 1;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete-produk').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.getAttribute('data-url');

            Swal.fire({
                title: 'Hapus Produk?',
                text: "Data produk ini akan dihapus secara permanen dari katalog.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus Sekarang',
                cancelButtonText: 'Batalkan',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-5 py-3 font-bold',
                    cancelButton: 'rounded-xl px-5 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            })
        });
    });
</script>
@endsection