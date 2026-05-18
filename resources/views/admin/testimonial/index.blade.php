@extends('layouts.admin')

@section('page-title', 'Kelola Testimonial')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Admin</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Feedback Pelanggan</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Katalog Testimonial</h1>
            <p class="text-slate-500 mt-2 font-medium">Kelola dan pantau semua ulasan pelanggan Anda dalam satu tempat.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ url('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <a href="{{ route('testimonials.create') }}" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus mr-2"></i> Tambah Testimonial
            </a>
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
                        <th class="px-8 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Profil Klien</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Jabatan</th>
                        <th class="px-6 py-5 text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Judul & Pesan</th>
                        <th class="px-8 py-5 text-right text-slate-500 font-bold text-[10px] uppercase tracking-[0.15em]">Navigasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($testimonials as $item)
                    <tr class="hover:bg-slate-50/50 transition-all group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-white shadow-md group-hover:scale-105 transition-transform">
                                    <img src="{{ asset('uploads/testimonials/' . $item->avatar) }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-800 text-base group-hover:text-indigo-600 transition-colors">{{ $item->nama }}</h4>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter italic">Terverifikasi</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-xs font-bold border border-indigo-100">
                                {{ $item->jabatan }}
                            </span>
                        </td>
                        <td class="px-6 py-6 max-w-md">
                            <h5 class="font-bold text-slate-700 text-sm mb-1 italic">"{{ $item->judul_singkat }}"</h5>
                            <p class="text-slate-500 text-xs leading-relaxed line-clamp-2 italic">{{ $item->pesan }}</p>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex items-center justify-end gap-2 transition-opacity">
                                <a href="{{ route('testimonials.edit', $item->id) }}" class="p-2.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('testimonials.destroy', $item->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="p-2.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all btn-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center">
                                <img src="https://illustrations.popsy.co/slate/communication.svg" style="height: 140px;" class="mb-4">
                                <h3 class="text-slate-800 font-bold text-lg">Belum Ada Testimonial</h3>
                                <p class="text-slate-400 text-sm font-medium">Testimonial dari klien akan muncul di sini setelah Anda menambahkannya.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: 'Hapus Testimonial?',
                text: "Data ulasan pelanggan ini akan dihapus secara permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-5 py-3 font-bold',
                    cancelButton: 'rounded-xl px-5 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });
</script>
@endsection