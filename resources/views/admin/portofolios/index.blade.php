@extends('layouts.admin')

@section('page-title', 'Kelola Portofolio')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-7xl">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-8 gap-6">
        <div>
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 text-xs font-semibold uppercase tracking-widest text-slate-400 list-none">
                    <li class="hover:text-indigo-600"><a href="{{ url('dashboard') }}">Admin</a></li>
                    <li><i class="fas fa-chevron-right text-[8px]"></i></li>
                    <li class="text-slate-600">Media & Portofolio</li>
                </ol>
            </nav>
            <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Galeri Portofolio</h1>
            <p class="text-slate-500 mt-2 font-medium">Kelola dokumentasi visual dan hasil karya Anda di sini.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ url('dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-bold rounded-2xl hover:bg-slate-50 transition-all shadow-sm">
                <i class="fas fa-arrow-left mr-2 text-slate-400"></i> Kembali
            </a>
            <button data-bs-toggle="modal" data-bs-target="#uploadModal" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-2xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-200 transition-all active:scale-95">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Foto Baru
            </button>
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

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($photos as $item)
        <div class="group bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
            <div class="relative aspect-video overflow-hidden">
                <img src="{{ asset('uploads/photo/' . $item->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent flex items-end p-6">
                    <div class="flex gap-2">
                        <button data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}" class="w-10 h-10 bg-white/20 backdrop-blur-md text-white rounded-xl hover:bg-amber-500 transition-colors flex items-center justify-center">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('portofolios.destroy', $item->id) }}" method="POST" class="d-inline form-delete">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn-delete w-10 h-10 bg-white/20 backdrop-blur-md text-white rounded-xl hover:bg-rose-500 transition-colors flex items-center justify-center">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <p class="text-[10px] font-black uppercase tracking-widest text-indigo-500 mb-1">Kegiatan / Proyek</p>
                <h3 class="text-lg font-bold text-slate-800 leading-tight">{{ $item->judul }}</h3>
                <div class="mt-4 pt-4 border-t border-slate-50 flex justify-between items-center">
                    <span class="text-xs text-slate-400 font-medium">
                        <i class="far fa-clock mr-1"></i> {{ $item->created_at->diffForHumans() }}
                    </span>
                    <span class="px-3 py-1 bg-slate-50 text-slate-500 text-[10px] font-bold rounded-lg border border-slate-100">
                        ID: #{{ $item->id }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-[2rem] py-20 border border-dashed border-slate-200 flex flex-col items-center">
            <img src="https://illustrations.popsy.co/slate/shining-stars.svg" style="height: 160px;" class="mb-6">
            <h3 class="text-slate-800 font-bold text-xl">Belum ada karya ditampilkan</h3>
            <p class="text-slate-400 mt-2">Mulai isi portofolio Anda untuk memukau klien.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $photos->links() }}
    </div>
</div>

<style>
    .modal-content {
        border: none;
        border-radius: 2rem;
        overflow: hidden;
    }

    .modal-header {
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem 2rem;
    }

    .modal-body {
        padding: 2rem;
    }

    .form-control {
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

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
</style>

<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-2xl">
            <div class="modal-header">
                <h5 class="font-black text-slate-800">Upload Portofolio Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('portofolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Pilih Photo</label>
                        <input type="file" name="image" class="form-control w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Kegiatan</label>
                        <input type="text" name="judul" class="form-control w-full" placeholder="Contoh: Dokumentasi Web Development">
                    </div>
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100">Simpan Karya</button>
                </form>
            </div>
        </div>
    </div>
</div>

@foreach ($photos as $item)
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-2xl">
            <div class="modal-header">
                <h5 class="font-black text-slate-800">Edit Portofolio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('portofolios.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id_photo" value="{{ $item->id }}">
                    <div class="mb-4">
                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-2">Preview Saat Ini</p>
                        <img src="{{ asset('uploads/photo/' . $item->image) }}" class="w-full h-32 object-cover rounded-xl border border-slate-100">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Ganti Photo (Opsional)</label>
                        <input type="hidden" name="old_image" value="{{ $item->image }}">
                        <input type="file" name="image" class="form-control w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Nama Kegiatan</label>
                        <input type="text" name="judul" class="form-control w-full" value="{{ $item->judul }}">
                    </div>
                    <button type="submit" class="w-full py-3 bg-amber-500 text-white font-bold rounded-xl hover:bg-amber-600 transition-all shadow-lg shadow-amber-100">Update Portofolio</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            let form = this.closest('form');
            Swal.fire({
                title: 'Hapus Photo?',
                text: "Karya ini akan dihapus dari galeri publik.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-5 py-3',
                    cancelButton: 'rounded-xl px-5 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
</script>
@endsection